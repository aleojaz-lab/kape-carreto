<?php

namespace App\Http\Controllers;

use App\Models\KcAuditLog;
use App\Models\KcInventory;
use App\Models\KcOrder;
use App\Models\KcOrderItem;
use App\Models\KcProduct;
use App\Models\KcPurchaseOrder;
use App\Models\KcSetting;
use App\Models\KcSupplier;
use App\Models\KcUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class KapeCarretoController extends Controller
{
    private const SYSTEM_NAME = 'Kape Carreto';
    private const LOCATION = 'Calapan City, Oriental Mindoro';

    private function hasCol(string $table, string $col): bool
    {
        return Schema::hasTable($table) && Schema::hasColumn($table, $col);
    }

    private function cleanName(?string $name): string
    {
        $v = trim((string) ($name ?? ''));
        return $v !== '' ? $v : 'Staff';
    }

    private function onlyCols(string $table, array $data): array
    {
        if (!Schema::hasTable($table)) {
            return [];
        }
        return array_intersect_key($data, array_flip(Schema::getColumnListing($table)));
    }

    private function fmtHours(?string $start, ?string $end): string
    {
        $s = trim((string) ($start ?? ''));
        $e = trim((string) ($end ?? ''));
        if ($s === '' && $e === '') {
            return '08:00 AM - 04:00 PM';
        }
        try {
            $a = $s !== '' ? Carbon::parse($s)->format('h:i A') : '';
            $b = $e !== '' ? Carbon::parse($e)->format('h:i A') : '';
            return trim($a . ($a && $b ? ' - ' : '') . $b);
        } catch (\Throwable $e) {
            return trim($s . ($s && $e ? ' - ' : '') . $e);
        }
    }

    private function audit(?KcUser $actor, string $module, string $action): void
    {
        if (!Schema::hasTable('kc_audit_logs')) {
            return;
        }
        $cols = Schema::getColumnListing('kc_audit_logs');
        $row = $this->onlyCols('kc_audit_logs', [
            'user_id' => $actor?->id,
            'user_name' => $this->cleanName($actor?->name),
            'user_role' => $actor?->role ?? 'system',
            'role' => $actor?->role ?? 'system',
            'module' => $module,
            'section' => $module,
            'action' => $action,
            'description' => $action,
            'details' => $action,
        ]);
        if (in_array('user_id', $cols, true) && empty($row['user_id'])) {
            $row['user_id'] = 0;
        }
        KcAuditLog::create($row);
    }

    private function nextPo(): string
    {
        $prefix = 'PO-' . now()->format('Ymd') . '-';
        $n = (Schema::hasTable('kc_purchase_orders') ? KcPurchaseOrder::count() : 0) + 1;
        do {
            $code = $prefix . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
            $n++;
        } while (Schema::hasTable('kc_purchase_orders') && KcPurchaseOrder::where('po_number', $code)->exists());
        return $code;
    }

    private function nextBatch(): string
    {
        $prefix = 'BATCH-' . now()->format('Ymd') . '-';
        $n = (Schema::hasTable('kc_purchase_orders') ? KcPurchaseOrder::count() : 0) + 1;
        $hasBatch = $this->hasCol('kc_purchase_orders', 'batch_number');
        do {
            $code = $prefix . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
            $n++;
        } while ($hasBatch && KcPurchaseOrder::where('batch_number', $code)->exists());
        return $code;
    }

    private function readPoMetaMap(): array
    {
        $map = session('kc_po_statuses', []);
        if (Schema::hasTable('kc_po_statuses')) {
            foreach (DB::table('kc_po_statuses')->get() as $r) {
                $map[(string) $r->purchase_order_id] = [
                    'status' => strtolower((string) ($r->status ?? 'preparing')),
                    'received_by' => $r->received_by ?? null,
                    'received_at' => $r->received_at ?? null,
                ];
            }
            return $map;
        }

        if (Schema::hasTable('kc_settings') && Schema::hasColumn('kc_settings', 'po_meta_json')) {
            $raw = DB::table('kc_settings')->value('po_meta_json');
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $k => $v) {
                        $map[(string) $k] = $v;
                    }
                }
            }
        }

        return $map;
    }

    private function writePoMeta(int $poId, string $status, ?string $actorName = null): void
    {
        $norm = strtolower(trim($status));
        $entry = [
            'status' => $norm,
            'received_by' => $norm === 'received' ? ($actorName ?: 'Staff') : null,
            'received_at' => $norm === 'received' ? now()->format('M d, Y h:i A') : null,
        ];

        $sess = session('kc_po_statuses', []);
        $sess[(string) $poId] = $entry;
        session(['kc_po_statuses' => $sess]);

        if (Schema::hasTable('kc_po_statuses')) {
            DB::table('kc_po_statuses')->updateOrInsert(
                ['purchase_order_id' => $poId],
                $this->onlyCols('kc_po_statuses', [
                    'purchase_order_id' => $poId,
                    'status' => $norm,
                    'received_by' => $entry['received_by'],
                    'received_at' => $entry['received_at'],
                    'updated_at' => now(),
                ])
            );
            return;
        }

        if (Schema::hasTable('kc_settings') && Schema::hasColumn('kc_settings', 'po_meta_json')) {
            $all = [];
            $raw = DB::table('kc_settings')->value('po_meta_json');
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $all = $decoded;
                }
            }
            $all[(string) $poId] = $entry;
            DB::table('kc_settings')->limit(1)->update(['po_meta_json' => json_encode($all)]);
        }
    }

    private function setPoStatus(KcPurchaseOrder $po, string $status, ?string $actorName = null): void
    {
        $norm = strtolower(trim($status));
        try {
            $po->update(['status' => $norm]);
        } catch (\Throwable $e) {
            if ($norm === 'received') {
                foreach (['completed', 'approved', 'delivered'] as $fallback) {
                    try {
                        $po->update(['status' => $fallback]);
                        break;
                    } catch (\Throwable $inner) {
                    }
                }
            }
        }
        $this->writePoMeta((int) $po->id, $norm, $actorName);
    }

    private function moveTable(): ?string
    {
        if (Schema::hasTable('kc_stock_movements')) {
            return 'kc_stock_movements';
        }
        if (Schema::hasTable('pending_stock_movements')) {
            return 'pending_stock_movements';
        }
        return null;
    }

    private function normDir(mixed $v): string
    {
        $low = strtolower(trim((string) $v));
        return in_array($low, ['out', 'stock_out', 'stock-out', 'spoilage', 'disposal', 'deduct', '0'], true) ? 'out' : 'in';
    }

    private function normStatus(mixed $v): string
    {
        $low = strtolower(trim((string) $v));
        if (in_array($low, ['approved', 'verified', 'completed', 'done', '1'], true)) {
            return 'approved';
        }
        if (in_array($low, ['rejected', 'declined', 'cancelled', '0'], true)) {
            return 'rejected';
        }
        return 'pending';
    }

    private function applyStock(KcInventory $inv, string $dir, float $qty, ?string $poNo = null, ?string $batchNo = null): float
    {
        if ($dir === 'in') {
            $upd = ['stock_qty' => (float) $inv->stock_qty + $qty];
            if ($this->hasCol('kc_inventories', 'batch_number') && !empty($batchNo)) {
                $upd['batch_number'] = $batchNo;
            }
            $inv->update($upd);
            if (!empty($batchNo)) {
                $map = session('kc_inv_batches', []);
                $map[(string) $inv->id] = $batchNo;
                session(['kc_inv_batches' => $map]);
            }
            if (!empty($poNo) && Schema::hasTable('kc_purchase_orders')) {
                $po = KcPurchaseOrder::where('po_number', $poNo)->first();
                if ($po) {
                    $this->setPoStatus($po, 'stocked_in', 'Manager Stock-In');
                }
            }
            return $qty;
        }

        $actual = min((float) $inv->stock_qty, $qty);
        $inv->decrement('stock_qty', $actual);
        return $actual;
    }

    private function recordMovement(array $entry): void
    {
        $table = $this->moveTable();
        $dir = $this->normDir($entry['direction'] ?? 'in');
        $st = $this->normStatus($entry['status'] ?? 'pending');
        $typeVal = $dir === 'out' ? 'stock_out' : 'stock_in';

        if ($table) {
            $cols = Schema::getColumnListing($table);
            $row = $this->onlyCols($table, [
                'inventory_id' => $entry['inventory_id'],
                'item_name' => $entry['item_name'],
                'unit' => $entry['unit'],
                'movement_type' => $typeVal,
                'type' => $typeVal,
                'po_number' => $entry['po_number'] ?? null,
                'batch_number' => $entry['batch_number'] ?? null,
                'reason' => $entry['reason'] ?? null,
                'quantity' => $entry['quantity'],
                'remarks' => $entry['remarks'] ?? null,
                'user_id' => $entry['actor_id'],
                'created_by' => $entry['actor_id'],
                'requested_by' => $entry['actor_id'],
                'requested_by_name' => $entry['actor_name'],
                'status' => $st,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach (['user_id', 'created_by', 'requested_by'] as $c) {
                if (in_array($c, $cols, true) && empty($row[$c])) {
                    $row[$c] = 0;
                }
            }
            $id = DB::table($table)->insertGetId($row);
            $map = session('kc_move_status', []);
            $map[(string) $id] = $st;
            session(['kc_move_status' => $map]);
            return;
        }

        $list = session('kc_moves', []);
        $list[] = array_merge($entry, [
            'id' => 'm_' . (count($list) + 1) . '_' . time(),
            'direction' => $dir,
            'movement_type' => $typeVal,
            'type' => $typeVal,
            'status' => $st,
            'created_at' => now()->format('M d, Y h:i A'),
        ]);
        session(['kc_moves' => $list]);
    }

    private function fetchMovements()
    {
        $table = $this->moveTable();
        $invMap = KcInventory::all()->keyBy('id');
        $userMap = KcUser::pluck('name', 'id')->map(fn ($n) => $this->cleanName($n));
        $stMap = session('kc_move_status', []);

        $normalizeObj = function (object $item) {
            $dir = $this->normDir($item->direction ?? ($item->movement_type ?? ($item->type ?? 'in')));
            $moveType = trim((string) ($item->movement_type ?? ''));
            if ($moveType === '') {
                $moveType = $dir === 'out' ? 'stock_out' : 'stock_in';
            }
            $typeVal = trim((string) ($item->type ?? ''));
            if ($typeVal === '') {
                $typeVal = $moveType;
            }

            $item->direction = $dir;
            $item->movement_type = $moveType;
            $item->type = $typeVal;
            $item->status = $this->normStatus($item->status ?? 'pending');
            $item->actor_name = $this->cleanName($item->actor_name ?? 'Staff');
            $item->requested_by_name = $this->cleanName($item->requested_by_name ?? $item->actor_name);
            $item->user_name = $this->cleanName($item->user_name ?? $item->actor_name);
            return $item;
        };

        if ($table) {
            $hasSt = Schema::hasColumn($table, 'status');
            return DB::table($table)->orderByDesc('id')->get()->map(function ($r) use ($invMap, $userMap, $stMap, $hasSt, $normalizeObj) {
                $inv = $invMap->get($r->inventory_id ?? null);
                $uid = $r->requested_by ?? $r->user_id ?? $r->created_by ?? null;
                $raw = $hasSt ? ($r->status ?? 'pending') : ($stMap[(string) ($r->id ?? '')] ?? 'pending');
                $rawDir = $r->movement_type ?? ($r->type ?? 'in');
                $dir = $this->normDir($rawDir);
                $fallbackType = $dir === 'out' ? 'stock_out' : 'stock_in';
                $actorName = $this->cleanName($r->requested_by_name ?? ($uid && isset($userMap[$uid]) ? $userMap[$uid] : 'Staff'));

                return $normalizeObj((object) [
                    'id' => $r->id,
                    'inventory_id' => $r->inventory_id ?? null,
                    'item_name' => $r->item_name ?? ($inv->item_name ?? 'Item'),
                    'unit' => $r->unit ?? ($inv->unit ?? ''),
                    'direction' => $dir,
                    'movement_type' => trim((string) $rawDir) !== '' ? (string) $rawDir : $fallbackType,
                    'type' => trim((string) ($r->type ?? '')) !== '' ? (string) $r->type : (trim((string) $rawDir) !== '' ? (string) $rawDir : $fallbackType),
                    'po_number' => $r->po_number ?? null,
                    'batch_number' => $r->batch_number ?? null,
                    'reason' => $r->reason ?? null,
                    'quantity' => (float) ($r->quantity ?? 0),
                    'remarks' => $r->remarks ?? null,
                    'actor_name' => $actorName,
                    'requested_by_name' => $actorName,
                    'user_name' => $actorName,
                    'status' => $this->normStatus($raw),
                    'created_at' => $r->created_at ?? null,
                ]);
            });
        }

        return collect(session('kc_moves', []))->reverse()->values()->map(function ($r) use ($normalizeObj) {
            return $normalizeObj((object) (array) $r);
        });
    }

    private function transitionMovement(string $id, string $target, ?KcUser $reviewer): ?object
    {
        $table = $this->moveTable();
        $stMap = session('kc_move_status', []);

        if ($table) {
            $row = DB::table($table)->where('id', $id)->first();
            if (!$row) {
                return null;
            }
            $hasSt = Schema::hasColumn($table, 'status');
            $curr = $hasSt ? $this->normStatus($row->status ?? 'pending') : $this->normStatus($stMap[$id] ?? 'pending');
            if ($curr !== 'pending') {
                return null;
            }
            if ($hasSt) {
                try {
                    DB::table($table)->where('id', $id)->update($this->onlyCols($table, [
                        'status' => $target,
                        'reviewed_by' => $reviewer?->id,
                        'approved_by' => $reviewer?->id,
                        'updated_at' => now(),
                    ]));
                } catch (\Throwable $e) {
                }
            }
            $stMap[$id] = $target;
            session(['kc_move_status' => $stMap]);

            $fresh = DB::table($table)->where('id', $id)->first();
            $rawDir = $fresh->movement_type ?? ($fresh->type ?? 'in');
            return (object) [
                'inventory_id' => $fresh->inventory_id ?? null,
                'item_name' => $fresh->item_name ?? 'Item',
                'unit' => $fresh->unit ?? '',
                'direction' => $this->normDir($rawDir),
                'movement_type' => $rawDir ?: ($this->normDir($rawDir) === 'out' ? 'stock_out' : 'stock_in'),
                'type' => $fresh->type ?? $rawDir,
                'po_number' => $fresh->po_number ?? null,
                'batch_number' => $fresh->batch_number ?? null,
                'quantity' => (float) ($fresh->quantity ?? 0),
                'status' => $target,
            ];
        }

        $list = session('kc_moves', []);
        foreach ($list as $i => $item) {
            if ((string) ($item['id'] ?? '') === $id) {
                if (($item['status'] ?? 'pending') !== 'pending') {
                    return null;
                }
                $list[$i]['status'] = $target;
                session(['kc_moves' => $list]);
                return (object) $list[$i];
            }
        }
        return null;
    }

    private function resolveView(string $primary, string $fallback): string
    {
        if (view()->exists($primary)) {
            return $primary;
        }
        return $fallback;
    }

    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('kc.portal');
        }
        $view = $this->resolveView('auth.login', 'kc-auth');
        return view($view, [
            'setting' => KcSetting::first(),
            'systemName' => self::SYSTEM_NAME,
            'locationLabel' => self::LOCATION,
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $ident = strtolower(trim($data['login']));
        $q = KcUser::query()->whereRaw('LOWER(TRIM(name)) = ?', [$ident]);
        if ($this->hasCol('kc_users', 'email')) {
            $q->orWhereRaw('LOWER(TRIM(email)) = ?', [$ident]);
        }
        $user = $q->first();

        if (!$user || !in_array(strtolower((string) $user->role), ['admin', 'manager', 'staff'], true)) {
            return back()->withInput($request->except('password'))->with('error', 'Account not found.');
        }

        $stored = (string) ($user->password ?? '');
        $ok = false;

        if ($stored !== '') {
            try {
                $ok = Hash::check($data['password'], $stored);
            } catch (\Throwable $e) {
                $ok = false;
            }
        }

        if (!$ok && $stored !== '' && hash_equals($stored, $data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
            $ok = true;
        }

        if (!$ok) {
            return back()->withInput($request->except('password'))->with('error', 'Incorrect password.');
        }

        if (!(bool) $user->is_active) {
            return back()->withInput($request->except('password'))->with('error', 'This account is inactive.');
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        return redirect()->route('kc.portal');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function buildReport(Request $request, $products): array
    {
        $actor = Auth::guard('web')->user();
        $role = strtolower((string) ($actor->role ?? 'staff'));

        $range = (string) $request->query('range', '');
        $start = (string) $request->query('start_date', '');
        $end = (string) $request->query('end_date', '');

        if ($range === 'daily' && $start === '' && $end === '') {
            $start = $end = now()->toDateString();
        } elseif ($range === 'weekly' && $start === '' && $end === '') {
            $start = now()->startOfWeek()->toDateString();
            $end = now()->endOfWeek()->toDateString();
        } elseif ($range === 'monthly' && $start === '' && $end === '') {
            $start = now()->startOfMonth()->toDateString();
            $end = now()->endOfMonth()->toDateString();
        }
        if ($start !== '' && $end === '') {
            $end = $start;
        } elseif ($end !== '' && $start === '') {
            $start = $end;
        }

        $staffFilter = (string) $request->query('staff_id', '');
        if ($role === 'staff') {
            $staffFilter = (string) $actor->id;
        }
        $catFilter = (string) $request->query('category', '');
        $hasStaff = $this->hasCol('kc_orders', 'staff_id');

        $orders = KcOrder::with('items')
            ->whereNotIn('status', ['cancelled', 'refunded', 'voided'])
            ->when($start !== '' && $end !== '', fn ($q) => $q->whereBetween('created_at', [min($start, $end) . ' 00:00:00', max($start, $end) . ' 23:59:59']))
            ->when($hasStaff && $staffFilter !== '', fn ($q) => $q->where('staff_id', $staffFilter))
            ->latest()
            ->get();

        $catMap = $products->pluck('category', 'id');
        $staffMap = KcUser::pluck('name', 'id')->map(fn ($n) => $this->cleanName($n));

        $rows = [];
        $totalSales = 0.0;
        $totalPaid = 0.0;
        $totalQty = 0;
        $seen = [];

        foreach ($orders as $ord) {
            $sid = $hasStaff ? ($ord->staff_id ?? null) : null;
            if ($role === 'staff' && $hasStaff && (string) $sid !== (string) $actor->id) {
                continue;
            }
            $ordTotal = (float) ($ord->total ?? $ord->total_amount ?? 0);
            $ordPaid = (float) ($ord->amount_tendered ?? $ord->cash_tendered ?? $ord->amount_paid ?? $ordTotal);

            foreach ($ord->items as $it) {
                $cat = $catMap[$it->product_id] ?? 'Menu';
                if ($catFilter !== '' && $cat !== $catFilter) {
                    continue;
                }
                $qty = (int) ($it->quantity ?? 1);
                $price = (float) ($it->price ?? $it->unit_price ?? 0);
                $sub = (float) ($it->subtotal ?? ($price * $qty));

                $totalSales += $sub;
                $totalQty += $qty;
                if (!in_array($ord->id, $seen, true)) {
                    $seen[] = $ord->id;
                    $totalPaid += $ordPaid;
                }

                $rows[] = [
                    'order_number' => $ord->order_number,
                    'date' => optional($ord->created_at)->format('Y-m-d h:i A') ?? '',
                    'staff_name' => $sid && isset($staffMap[$sid]) ? $staffMap[$sid] : $this->cleanName($actor->name),
                    'menu_name' => $it->product_name,
                    'category' => $cat,
                    'qty' => $qty,
                    'payment_method' => 'Cash',
                    'line_total' => $sub,
                ];
            }
        }

        return [
            'startDate' => $start,
            'endDate' => $end,
            'filterCategory' => $catFilter,
            'filterStaffId' => $staffFilter,
            'reportRows' => $rows,
            'reportOrdersCount' => count($seen),
            'reportTotalQty' => $totalQty,
            'reportTotalPaid' => $totalPaid,
            'reportTotalSales' => $totalSales,
        ];
    }

    public function index(Request $request)
    {
        $currentUser = Auth::guard('web')->user();
        $role = in_array($currentUser->role, ['admin', 'manager', 'staff'], true) ? $currentUser->role : 'staff';
        $defaultTab = $role === 'staff' ? 'pos' : 'dashboard';
        $tab = (string) $request->query('tab', $defaultTab);

        if ($tab === 'audit' && $role !== 'admin') {
            $tab = $defaultTab;
        }
        if ($tab === 'barista' && $role === 'manager') {
            $tab = 'dashboard';
        }
        if ($tab === 'dashboard' && $role === 'staff') {
            $tab = 'pos';
        }

        $products = KcProduct::orderBy('category')->orderBy('name')->get();
        $invBatchMap = session('kc_inv_batches', []);
        $unitCostMap = session('kc_inv_unit_costs', []);

        $inventories = KcInventory::orderBy('item_name')->get()->map(function ($inv) use ($invBatchMap, $unitCostMap) {
            $qty = (float) ($inv->stock_qty ?? 0);
            $thresh = (float) ($inv->reorder_level ?? 5);
            $expired = !empty($inv->expiration_date) && now()->startOfDay()->gt(Carbon::parse($inv->expiration_date)->startOfDay());

            $inv->low_threshold = $thresh;
            $inv->is_low_stock = $qty <= $thresh;
            $inv->is_expired_item = $expired;
            $inv->display_batch_no = ($this->hasCol('kc_inventories', 'batch_number') && !empty($inv->batch_number))
                ? (string) $inv->batch_number
                : ($invBatchMap[(string) $inv->id] ?? '-');
            $inv->suggested_unit_cost = (float) ($inv->unit_cost ?? $inv->cost_per_unit ?? ($unitCostMap[(string) $inv->id] ?? 0));
            return $inv;
        });

        $lowStockItems = $inventories->where('is_low_stock', true)->values();

        $products = $products->map(function ($prod) use ($inventories) {
            $pName = strtolower(trim((string) $prod->name));
            $reason = null;
            foreach ($inventories as $inv) {
                $iName = strtolower(trim((string) $inv->item_name));
                if ($pName !== '' && $iName !== '' && (str_contains($pName, $iName) || str_contains($iName, $pName))) {
                    if ($inv->is_expired_item) {
                        $reason = "Expired: {$inv->item_name}";
                        break;
                    }
                    if ((float) ($inv->stock_qty ?? 0) <= 0) {
                        $reason = "Out of stock: {$inv->item_name}";
                        break;
                    }
                }
            }
            $prod->is_blocked = $reason !== null;
            $prod->blocked_reason = $reason;
            return $prod;
        });

        $categories = $products->pluck('category')
            ->merge($this->hasCol('kc_inventories', 'category') ? KcInventory::pluck('category') : collect())
            ->map(fn ($c) => trim((string) $c))
            ->filter()
            ->push('Add-ons')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $addonProducts = $products->filter(function ($p) {
            $c = strtolower(trim((string) $p->category));
            $n = strtolower(trim((string) $p->name));
            return str_contains($c, 'add-on')
                || str_contains($c, 'addon')
                || str_contains($n, 'add-on')
                || str_contains($n, 'addon');
        })->map(fn ($p) => [
            'id' => $p->id,
            'name' => (string) $p->name,
            'price' => (float) ($p->price ?? 0),
        ])->values()->all();

        $suppliers = KcSupplier::orderBy('name')->get();

        $poRange = (string) $request->query('po_range', '');
        $poStart = (string) $request->query('po_start_date', '');
        $poEnd = (string) $request->query('po_end_date', '');
        $poSupFilter = (string) $request->query('po_supplier_id', '');

        if ($poRange === 'daily' && $poStart === '' && $poEnd === '') {
            $poStart = $poEnd = now()->toDateString();
        } elseif ($poRange === 'weekly' && $poStart === '' && $poEnd === '') {
            $poStart = now()->startOfWeek()->toDateString();
            $poEnd = now()->endOfWeek()->toDateString();
        } elseif ($poRange === 'monthly' && $poStart === '' && $poEnd === '') {
            $poStart = now()->startOfMonth()->toDateString();
            $poEnd = now()->endOfMonth()->toDateString();
        }
        if ($poStart !== '' && $poEnd === '') {
            $poEnd = $poStart;
        } elseif ($poEnd !== '' && $poStart === '') {
            $poStart = $poEnd;
        }

        $poBatchMap = session('kc_po_batches', []);
        $poMetaMap = $this->readPoMetaMap();

        $purchaseOrders = KcPurchaseOrder::with('supplier')
            ->when($poStart !== '' && $poEnd !== '', fn ($q) => $q->whereBetween('created_at', [min($poStart, $poEnd) . ' 00:00:00', max($poStart, $poEnd) . ' 23:59:59']))
            ->when($poSupFilter !== '', fn ($q) => $q->where('supplier_id', $poSupFilter))
            ->latest()
            ->get()
            ->map(function ($po) use ($poBatchMap, $poMetaMap) {
                $po->resolved_batch_no = ($this->hasCol('kc_purchase_orders', 'batch_number') && !empty($po->batch_number))
                    ? (string) $po->batch_number
                    : ($poBatchMap[(string) $po->id] ?? ('BATCH-' . optional($po->created_at)->format('Ymd') . '-' . str_pad((string) $po->id, 3, '0', STR_PAD_LEFT)));
                $meta = $poMetaMap[(string) $po->id] ?? null;
                $rawSt = strtolower((string) ($meta['status'] ?? $po->status));
                $po->display_status = $rawSt === 'pending' ? 'preparing' : $rawSt;
                $po->received_by_name = $meta['received_by'] ?? null;
                $po->received_at_label = $meta['received_at'] ?? null;
                return $po;
            });

        $readyForStockInOrders = $purchaseOrders->filter(function ($po) {
            return $po->display_status === 'received';
        })->values();

        $batchNumbers = $purchaseOrders->pluck('resolved_batch_no')
            ->merge($inventories->pluck('display_batch_no'))
            ->map(fn ($b) => trim((string) $b))
            ->filter(fn ($b) => $b !== '' && $b !== '-')
            ->unique()
            ->values()
            ->all();

        $scheduleMap = session('kc_schedules', []);
        $shiftNames = collect($scheduleMap)->pluck('shift_name')
            ->merge($this->hasCol('kc_users', 'shift_schedule') ? KcUser::pluck('shift_schedule') : collect())
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->merge(['First Cashier', 'Second Cashier', 'Barista Shift'])
            ->unique()
            ->values()
            ->all();

        $startTimes = collect($scheduleMap)->pluck('start_time')
            ->map(fn ($t) => trim((string) $t))
            ->filter()
            ->merge(['08:00', '06:00', '14:00'])
            ->unique()
            ->values()
            ->all();

        $endTimes = collect($scheduleMap)->pluck('end_time')
            ->map(fn ($t) => trim((string) $t))
            ->filter()
            ->merge(['16:00', '14:00', '22:00'])
            ->unique()
            ->values()
            ->all();

        $scheduleOptions = [
            'shifts' => $shiftNames,
            'start_times' => $startTimes,
            'end_times' => $endTimes,
        ];

        $availableRoles = match ($role) {
            'manager' => ['staff'],
            'admin' => ['manager', 'staff'],
            default => [],
        };

        $users = match ($role) {
            'admin' => KcUser::whereIn('role', ['manager', 'staff'])->orderBy('role')->orderBy('name')->get(),
            'manager' => KcUser::where('role', 'staff')->orderBy('name')->get(),
            default => collect(),
        };

        $scheduleUsers = in_array($role, ['admin', 'manager'], true)
            ? KcUser::whereIn('role', ['manager', 'staff'])->orderBy('role')->orderBy('name')->get()
            : collect();

        $staffUsers = KcUser::where('role', 'staff')->orderBy('name')->get();
        $kitchenMap = session('kc_kitchen', []);
        $hasStaff = $this->hasCol('kc_orders', 'staff_id');

        $orders = KcOrder::with('items')->latest()->get()->map(function ($ord) use ($kitchenMap) {
            $ord->kitchen_status = $kitchenMap[(string) $ord->id] ?? ($ord->status === 'voided' ? 'voided' : 'queued');
            return $ord;
        });

        $stockMovements = $this->fetchMovements();
        $pendingStockMovements = $stockMovements->where('status', 'pending')->values();
        $pendingPoCount = $purchaseOrders->where('display_status', 'preparing')->count();

        $activeOrders = $orders->whereNotIn('status', ['cancelled', 'refunded', 'voided']);
        if ($role === 'staff' && $hasStaff) {
            $activeOrders = $activeOrders->filter(fn ($o) => (string) ($o->staff_id ?? '') === (string) $currentUser->id);
        }
        $grossSales = (float) $activeOrders->sum(fn ($o) => (float) ($o->total ?? $o->total_amount ?? 0));
        $totalItemsSold = (int) $activeOrders->sum(fn ($o) => $o->items->sum('quantity'));

        return view('kape-carreto', array_merge($this->buildReport($request, $products), [
            'systemName' => self::SYSTEM_NAME,
            'locationLabel' => self::LOCATION,
            'setting' => KcSetting::first(),
            'currentUser' => $currentUser,
            'role' => $role,
            'tab' => $tab,
            'products' => $products,
            'categories' => $categories,
            'addonProducts' => $addonProducts,
            'inventories' => $inventories,
            'lowStockItems' => $lowStockItems,
            'batchNumbers' => $batchNumbers,
            'suppliers' => $suppliers,
            'purchaseOrders' => $purchaseOrders,
            'readyForStockInOrders' => $readyForStockInOrders,
            'pendingPoCount' => $pendingPoCount,
            'poRange' => $poRange,
            'poStart' => $poStart,
            'poEnd' => $poEnd,
            'poSupplierFilter' => $poSupFilter,
            'shiftOptions' => $shiftNames,
            'scheduleOptions' => $scheduleOptions,
            'availableRoles' => $availableRoles,
            'users' => $users,
            'scheduleUsers' => $scheduleUsers,
            'scheduleMap' => $scheduleMap,
            'staffUsers' => $staffUsers,
            'orders' => $orders,
            'stockMovements' => $stockMovements,
            'pendingStockMovements' => $pendingStockMovements,
            'grossSales' => $grossSales,
            'totalItemsSold' => $totalItemsSold,
            'auditLogs' => $role === 'admin' ? KcAuditLog::latest()->take(30)->get() : collect(),
            'nextPoNumber' => $this->nextPo(),
            'nextBatchNumber' => $this->nextBatch(),
        ]));
    }

    public function storeUser(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'staff') {
            return back()->with('error', 'Staff cannot create accounts.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'shift_schedule' => ['required', 'string', 'max:80'],
            'start_time' => ['required', 'string', 'max:30'],
            'end_time' => ['required', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
        ];
        if ($actor->role === 'admin') {
            $rules['role'] = ['required', 'in:manager,staff'];
        }
        $data = $request->validate($rules);

        $targetRole = $actor->role === 'admin' ? $data['role'] : 'staff';
        $clean = $this->cleanName($data['name']);
        $shift = trim($data['shift_schedule']);
        $hours = $this->fmtHours($data['start_time'], $data['end_time']);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '.', strtolower($clean)), '.') ?: 'user';

        $user = KcUser::create($this->onlyCols('kc_users', [
            'name' => $clean,
            'email' => $slug . '.' . ((int) KcUser::max('id') + 1) . '@kapecarreto.local',
            'password' => Hash::make($data['password'] ?? 'password123'),
            'role' => $targetRole,
            'shift_schedule' => $shift,
            'manager_id' => $targetRole === 'staff' ? $actor->id : null,
            'is_active' => true,
        ]));

        $sched = session('kc_schedules', []);
        $sched[(string) $user->id] = [
            'shift_name' => $shift,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'shift_hours' => $hours,
        ];
        session(['kc_schedules' => $sched]);

        $this->audit($actor, 'Accounts', "Created {$targetRole} account: {$clean} ({$shift}, {$hours})");
        return back()->with('success', "Created {$targetRole} account for {$clean}.");
    }

    public function saveSchedule(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if (!in_array($actor->role, ['admin', 'manager'], true)) {
            return back()->with('error', 'Not authorized.');
        }

        $data = $request->validate([
            'user_id' => ['required', 'exists:kc_users,id'],
            'shift_name' => ['required', 'string', 'max:80'],
            'start_time' => ['required', 'string', 'max:30'],
            'end_time' => ['required', 'string', 'max:30'],
        ]);

        $target = KcUser::findOrFail($data['user_id']);
        $shift = trim($data['shift_name']);
        $hours = $this->fmtHours($data['start_time'], $data['end_time']);

        if ($this->hasCol('kc_users', 'shift_schedule')) {
            $target->update(['shift_schedule' => $shift]);
        }

        $sched = session('kc_schedules', []);
        $sched[(string) $target->id] = [
            'shift_name' => $shift,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'shift_hours' => $hours,
        ];
        session(['kc_schedules' => $sched]);

        $this->audit($actor, 'Shifts', "Updated shift for {$this->cleanName($target->name)}: {$shift} ({$hours})");
        return back()->with('success', "Updated shift for {$this->cleanName($target->name)} ({$hours}).");
    }

    public function toggleUser(KcUser $user)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'staff' || ($actor->role === 'manager' && $user->role !== 'staff')) {
            return back()->with('error', 'Not authorized.');
        }
        $user->update(['is_active' => !$user->is_active]);
        $state = $user->is_active ? 'activated' : 'deactivated';
        $this->audit($actor, 'Accounts', "Account {$state}: {$this->cleanName($user->name)}");
        return back()->with('success', "Account {$state}.");
    }

    public function destroyUser(KcUser $user)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'staff' || (int) $actor->id === (int) $user->id || ($actor->role === 'manager' && $user->role !== 'staff')) {
            return back()->with('error', 'Cannot delete this account.');
        }
        $name = $this->cleanName($user->name);
        $user->delete();
        $this->audit($actor, 'Accounts', "Deleted account: {$name}");
        return back()->with('success', "Deleted account {$name}.");
    }

    public function storeProduct(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'admin') {
            return back()->with('error', 'Admin has view-only access to Menu.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'ingredients' => ['nullable', 'string', 'max:500'],
        ]);

        $cleanName = trim($data['name']);
        $cleanCat = trim($data['category']);
        $words = preg_split('/\s+/', strtoupper($cleanName));
        $code = substr($words[0] ?? 'KC', 0, 1) . substr($words[1] ?? ($words[0] ?? 'X'), 0, 1);

        KcProduct::create($this->onlyCols('kc_products', [
            'code' => $code,
            'name' => $cleanName,
            'category' => $cleanCat,
            'price' => (float) $data['price'],
            'ingredients' => trim((string) ($data['ingredients'] ?? '')),
            'subtitle' => $cleanCat,
        ]));

        $this->audit($actor, 'Menu', "Added menu item: {$cleanName} ({$cleanCat})");
        return back()->with('success', "Menu item '{$cleanName}' added.");
    }

    public function storeOrder(Request $request)
    {
        $actor = Auth::guard('web')->user();
        $request->validate([
            'cart_json' => ['required', 'string'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'amount_tendered' => ['required', 'numeric', 'min:0.01'],
        ]);

        $cart = json_decode($request->input('cart_json', '[]'), true);
        if (!is_array($cart) || count($cart) === 0) {
            return back()->withInput()->with('error', 'Add at least one item to the cart before checkout.');
        }

        $inventories = KcInventory::all();
        $subtotal = 0.0;

        foreach ($cart as $line) {
            $qty = (int) ($line['qty'] ?? 0);
            $price = (float) ($line['price'] ?? 0);
            $addonPrice = (float) ($line['addon_price'] ?? 0);
            if ($qty <= 0 || $price < 0 || $addonPrice < 0) {
                return back()->withInput()->with('error', 'Invalid item quantity or price.');
            }

            $pName = strtolower(trim((string) ($line['name'] ?? '')));
            foreach ($inventories as $inv) {
                $iName = strtolower(trim((string) $inv->item_name));
                if ($pName !== '' && $iName !== '' && (str_contains($pName, $iName) || str_contains($iName, $pName))) {
                    if (!empty($inv->expiration_date) && now()->startOfDay()->gt(Carbon::parse($inv->expiration_date)->startOfDay())) {
                        return back()->withInput()->with('error', "Cannot checkout: {$inv->item_name} batch is expired.");
                    }
                    if ((float) ($inv->stock_qty ?? 0) < $qty || (float) ($inv->stock_qty ?? 0) <= 0) {
                        return back()->withInput()->with('error', "Cannot checkout: insufficient stock for {$inv->item_name}.");
                    }
                }
            }

            $subtotal += ($price + $addonPrice) * $qty;
        }

        $discount = max(0.0, (float) $request->input('discount', 0));
        $total = max(0.0, $subtotal - $discount);
        $tendered = (float) $request->input('amount_tendered', 0);

        if ($tendered < $total) {
            return back()->withInput()->with('error', 'Cash tendered must be at least ₱' . number_format($total, 2) . '.');
        }

        $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) (KcOrder::count() + 1), 3, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($actor, $cart, $inventories, $orderNumber, $subtotal, $discount, $total, $tendered) {
            $order = KcOrder::create($this->onlyCols('kc_orders', [
                'order_number' => $orderNumber,
                'customer_name' => 'Walk-in Customer',
                'staff_id' => $actor->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'total_amount' => $total,
                'amount_tendered' => $tendered,
                'cash_tendered' => $tendered,
                'amount_paid' => $tendered,
                'change_amount' => max(0.0, $tendered - $total),
                'payment_method' => 'Cash',
                'payment_status' => 'paid',
                'status' => 'completed',
            ]));

            foreach ($cart as $line) {
                $qty = max(1, (int) ($line['qty'] ?? 1));
                $unit = (float) ($line['price'] ?? 0) + (float) ($line['addon_price'] ?? 0);
                $spec = implode(' | ', array_filter([
                    !empty($line['size']) ? 'Size: ' . $line['size'] : null,
                    !empty($line['temp']) ? $line['temp'] : null,
                    !empty($line['sugar']) ? 'Sugar: ' . $line['sugar'] : null,
                    !empty($line['addon']) ? 'Add-on: ' . $line['addon'] : null,
                    !empty($line['notes']) ? 'Note: ' . $line['notes'] : null,
                ]));

                KcOrderItem::create($this->onlyCols('kc_order_items', [
                    'order_id' => $order->id,
                    'product_id' => $line['id'] ?? null,
                    'product_name' => ($line['name'] ?? 'Item') . ($spec !== '' ? " ({$spec})" : ''),
                    'quantity' => $qty,
                    'price' => $unit,
                    'unit_price' => $unit,
                    'subtotal' => $unit * $qty,
                    'line_total' => $unit * $qty,
                ]));

                $pName = strtolower(trim((string) ($line['name'] ?? '')));
                foreach ($inventories as $inv) {
                    $iName = strtolower(trim((string) $inv->item_name));
                    if ($pName !== '' && $iName !== '' && (str_contains($pName, $iName) || str_contains($iName, $pName))) {
                        $deduct = min((float) $inv->stock_qty, (float) $qty);
                        if ($deduct > 0) {
                            $inv->decrement('stock_qty', $deduct);
                        }
                    }
                }
            }

            $kMap = session('kc_kitchen', []);
            $kMap[(string) $order->id] = 'queued';
            session(['kc_kitchen' => $kMap]);

            $this->audit($actor, 'POS', "Completed Cash Order #{$orderNumber} (₱" . number_format($total, 2) . ')');
        });

        return back()->with('success', "Cash Order #{$orderNumber} completed and sent to Barista Queue.");
    }

    public function updateKitchenStatus(Request $request, KcOrder $order)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'manager') {
            return back()->with('error', 'Barista Queue is managed by cart staff.');
        }
        $data = $request->validate([
            'kitchen_status' => ['required', 'in:queued,preparing,ready,served'],
        ]);
        $kMap = session('kc_kitchen', []);
        $kMap[(string) $order->id] = $data['kitchen_status'];
        session(['kc_kitchen' => $kMap]);

        $this->audit($actor, 'Barista Queue', "Order #{$order->order_number} marked " . strtoupper($data['kitchen_status']));
        return back()->with('success', "Order #{$order->order_number} updated to " . strtoupper($data['kitchen_status']) . '.');
    }

    public function storeInventory(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'admin') {
            return back()->with('error', 'Admin has view-only access to Inventory.');
        }

        $perishable = $request->boolean('is_perishable');
        $data = $request->validate([
            'item_name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:30'],
            'stock_qty' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:60'],
            'is_perishable' => ['nullable'],
            'expiration_date' => [$perishable ? 'required' : 'nullable', 'date'],
        ]);

        if ($perishable && !empty($data['expiration_date']) && now()->startOfDay()->gt(Carbon::parse($data['expiration_date'])->startOfDay())) {
            return back()->withInput()->with('error', 'Expiration date cannot be in the past.');
        }

        $batch = trim((string) ($data['batch_number'] ?? '')) ?: $this->nextBatch();
        $sup = KcSupplier::first();

        $inv = KcInventory::create($this->onlyCols('kc_inventories', [
            'item_name' => trim($data['item_name']),
            'unit' => trim($data['unit']),
            'stock_qty' => (float) $data['stock_qty'],
            'reorder_level' => (float) $data['reorder_level'],
            'unit_cost' => (float) ($data['unit_cost'] ?? 0),
            'cost_per_unit' => (float) ($data['unit_cost'] ?? 0),
            'batch_number' => $batch,
            'is_perishable' => $perishable,
            'expiration_date' => $perishable ? ($data['expiration_date'] ?? null) : null,
            'supplier_id' => $sup?->id,
        ]));

        $bMap = session('kc_inv_batches', []);
        $bMap[(string) $inv->id] = $batch;
        session(['kc_inv_batches' => $bMap]);

        if (isset($data['unit_cost'])) {
            $cMap = session('kc_inv_unit_costs', []);
            $cMap[(string) $inv->id] = (float) $data['unit_cost'];
            session(['kc_inv_unit_costs' => $cMap]);
        }

        $this->audit($actor, 'Inventory', "Added inventory item: {$inv->item_name} [{$batch}]");
        return back()->with('success', "Added '{$inv->item_name}' [{$batch}].");
    }

    public function stockIn(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role !== 'manager') {
            return back()->with('error', 'Only Manager can perform Stock-In.');
        }

        $item = KcInventory::findOrFail($request->input('inventory_id'));
        $perishable = (bool) ($item->is_perishable ?? false);

        $data = $request->validate([
            'inventory_id' => ['required', 'exists:kc_inventories,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'po_number' => ['nullable', 'string', 'max:60'],
            'batch_number' => ['nullable', 'string', 'max:60'],
            'expiration_date' => [$perishable ? 'required' : 'nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        if ($perishable && !empty($data['expiration_date'])) {
            if (now()->startOfDay()->gt(Carbon::parse($data['expiration_date'])->startOfDay())) {
                return back()->withInput()->with('error', 'Past expiration dates are not allowed.');
            }
            $item->update(['expiration_date' => $data['expiration_date']]);
        }

        $poNo = trim((string) ($data['po_number'] ?? '')) ?: $this->nextPo();
        $batch = trim((string) ($data['batch_number'] ?? '')) ?: $this->nextBatch();

        $this->recordMovement([
            'inventory_id' => $item->id,
            'item_name' => $item->item_name,
            'unit' => $item->unit,
            'direction' => 'in',
            'po_number' => $poNo,
            'batch_number' => $batch,
            'reason' => null,
            'quantity' => (float) $data['quantity'],
            'remarks' => $data['remarks'] ?? null,
            'actor_id' => $actor->id,
            'actor_name' => $this->cleanName($actor->name),
            'status' => 'approved',
        ]);

        $this->applyStock($item, 'in', (float) $data['quantity'], $poNo, $batch);
        $this->audit($actor, 'Stock-In', "Stock-In +{$data['quantity']} {$item->unit} on {$item->item_name} [{$batch}]");
        return back()->with('success', "Stock-In applied (+{$data['quantity']} {$item->unit}) to {$item->item_name}.");
    }

    public function stockOut(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'admin') {
            return back()->with('error', 'Admin has view-only access to Stock-Out.');
        }

        $data = $request->validate([
            'inventory_id' => ['required', 'exists:kc_inventories,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'in:expired,spilled,damaged,disposal,used'],
            'batch_number' => ['nullable', 'string', 'max:60'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $item = KcInventory::findOrFail($data['inventory_id']);
        $batch = trim((string) ($data['batch_number'] ?? ''));
        $isMgr = $actor->role === 'manager';

        $this->recordMovement([
            'inventory_id' => $item->id,
            'item_name' => $item->item_name,
            'unit' => $item->unit,
            'direction' => 'out',
            'po_number' => null,
            'batch_number' => $batch !== '' ? $batch : null,
            'reason' => $data['reason'],
            'quantity' => (float) $data['quantity'],
            'remarks' => $data['remarks'] ?? null,
            'actor_id' => $actor->id,
            'actor_name' => $this->cleanName($actor->name),
            'status' => $isMgr ? 'approved' : 'pending',
        ]);

        if ($isMgr) {
            $applied = $this->applyStock($item, 'out', (float) $data['quantity'], null, $batch ?: null);
            $this->audit($actor, 'Spoilage / Stock-Out', "Stock-Out -{$applied} {$item->unit} on {$item->item_name} ({$data['reason']})");
            return back()->with('success', "Stock-Out applied (-{$applied} {$item->unit}) from {$item->item_name}.");
        }

        $this->audit($actor, 'Spoilage / Stock-Out', "Submitted Stock-Out -{$data['quantity']} {$item->unit} on {$item->item_name} ({$data['reason']})");
        return back()->with('success', 'Stock-Out submitted for Manager approval.');
    }

    public function approveMovement(string $movementId)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role !== 'manager') {
            return back()->with('error', 'Only Manager can approve stock movements.');
        }
        $mv = $this->transitionMovement($movementId, 'approved', $actor);
        if (!$mv) {
            return back()->with('error', 'Movement not found or already reviewed.');
        }
        $item = KcInventory::find($mv->inventory_id);
        if (!$item) {
            return back()->with('error', 'Inventory item not found.');
        }
        $applied = $this->applyStock($item, (string) $mv->direction, (float) $mv->quantity, $mv->po_number ?? null, $mv->batch_number ?? null);
        $this->audit($actor, 'Inventory', "Approved {$mv->direction} ({$applied} {$item->unit}) on {$item->item_name}");
        return back()->with('success', "Approved stock movement for {$item->item_name}.");
    }

    public function rejectMovement(string $movementId)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role !== 'manager') {
            return back()->with('error', 'Only Manager can reject stock movements.');
        }
        $mv = $this->transitionMovement($movementId, 'rejected', $actor);
        if (!$mv) {
            return back()->with('error', 'Movement not found or already reviewed.');
        }
        $this->audit($actor, 'Inventory', "Rejected stock movement on {$mv->item_name}");
        return back()->with('success', 'Stock movement rejected.');
    }

    public function storeSupplier(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if (!in_array($actor->role, ['admin', 'manager'], true)) {
            return back()->with('error', 'Only Manager or Admin can add suppliers.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'items_supplied' => ['nullable', 'string', 'max:255'],
        ]);

        $cleanName = trim($data['name']);
        $cleanContact = trim((string) ($data['contact_person'] ?? ''));
        $cleanPhone = trim((string) ($data['phone'] ?? ''));
        $cleanEmail = trim((string) ($data['email'] ?? ''));
        $cleanAddress = trim((string) ($data['address'] ?? ''));
        $itemsSupplied = trim((string) ($data['items_supplied'] ?? ''));
        if ($itemsSupplied === '') {
            $itemsSupplied = $cleanAddress !== '' ? $cleanAddress : 'General Supplies';
        }

        $sup = KcSupplier::create($this->onlyCols('kc_suppliers', [
            'name' => $cleanName,
            'contact_name' => $cleanContact,
            'contact_person' => $cleanContact,
            'phone' => $cleanPhone,
            'contact_number' => $cleanPhone,
            'email' => $cleanEmail,
            'address' => $cleanAddress,
            'items_supplied' => $itemsSupplied,
        ]));

        $this->audit($actor, 'Suppliers', "Added supplier: {$sup->name}");
        return back()->with('success', "Supplier '{$sup->name}' added.");
    }

    public function storePurchaseOrder(Request $request)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'admin') {
            return back()->with('error', 'Admin has view-only access to Purchase Orders.');
        }

        $data = $request->validate([
            'po_number' => ['nullable', 'string', 'max:60'],
            'batch_number' => ['required', 'string', 'max:60'],
            'supplier_id' => ['required', 'exists:kc_suppliers,id'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
            'selected_items' => ['required', 'array', 'min:1'],
            'selected_items.*' => ['required', 'string'],
            'item_qty' => ['nullable', 'array'],
            'item_unit_cost' => ['nullable', 'array'],
        ]);

        $poNo = trim((string) ($data['po_number'] ?? '')) ?: $this->nextPo();
        $batch = trim($data['batch_number']);
        $qtys = $request->input('item_qty', []);
        $costs = $request->input('item_unit_cost', []);
        $lines = [];
        $computedTotal = 0.0;

        foreach ($data['selected_items'] as $idx => $raw) {
            $raw = trim((string) $raw);
            if ($raw === '') {
                continue;
            }
            $name = trim(explode('|', $raw)[0] ?? $raw);
            $qty = max(1, (int) ($qtys[$idx] ?? 1));
            $unitCost = max(0.0, (float) ($costs[$idx] ?? 0));
            $lineCost = $qty * $unitCost;
            $computedTotal += $lineCost;

            $lines[] = $unitCost > 0
                ? "{$name} x{$qty} @ ₱" . number_format($unitCost, 2) . " ({$batch})"
                : "{$name} x{$qty} ({$batch})";
        }

        if (empty($lines)) {
            return back()->withInput()->with('error', 'Select at least one item.');
        }

        $finalTotal = (float) $data['total_amount'] > 0 ? (float) $data['total_amount'] : $computedTotal;

        $po = KcPurchaseOrder::create($this->onlyCols('kc_purchase_orders', [
            'po_number' => $poNo,
            'batch_number' => $batch,
            'supplier_id' => $data['supplier_id'],
            'items_summary' => implode(', ', $lines),
            'total_amount' => $finalTotal,
            'status' => $actor->role === 'manager' ? 'approved' : 'pending',
            'requested_by' => $actor->id,
            'requested_by_name' => $this->cleanName($actor->name),
            'created_by' => $actor->id,
            'user_id' => $actor->id,
        ]));

        $bMap = session('kc_po_batches', []);
        $bMap[(string) $po->id] = $batch;
        session(['kc_po_batches' => $bMap]);

        $this->audit($actor, 'Purchase Order', "Created PO {$po->po_number} [{$batch}] — ₱" . number_format($finalTotal, 2));
        return back()->with('success', "PO {$po->po_number} [{$batch}] saved for ₱" . number_format($finalTotal, 2) . '.');
    }

    public function approvePurchaseOrder(KcPurchaseOrder $purchaseOrder)
    {
        $actor = Auth::guard('web')->user();
        if (!in_array($actor->role, ['admin', 'manager'], true)) {
            return back()->with('error', 'Only Manager or Admin can approve POs.');
        }
        $this->setPoStatus($purchaseOrder, 'approved', $this->cleanName($actor->name));
        $this->audit($actor, 'Purchase Order', "Approved PO {$purchaseOrder->po_number}");
        return back()->with('success', "PO {$purchaseOrder->po_number} approved.");
    }

    public function receivePurchaseOrder(KcPurchaseOrder $purchaseOrder)
    {
        $actor = Auth::guard('web')->user();
        if ($actor->role === 'admin') {
            return back()->with('error', 'Admin has view-only access to Purchase Orders.');
        }

        $poBatchMap = session('kc_po_batches', []);
        $batch = ($this->hasCol('kc_purchase_orders', 'batch_number') && !empty($purchaseOrder->batch_number))
            ? (string) $purchaseOrder->batch_number
            : ($poBatchMap[(string) $purchaseOrder->id] ?? $this->nextBatch());

        $actorLabel = $this->cleanName($actor->name) . ' (' . strtoupper((string) $actor->role) . ')';
        $this->setPoStatus($purchaseOrder, 'received', $actorLabel);
        $this->audit($actor, 'Purchase Order', "Marked PO {$purchaseOrder->po_number} [{$batch}] as RECEIVED — ready for Manager Stock-In");

        if ($actor->role === 'staff') {
            return back()->with('success', "PO {$purchaseOrder->po_number} [{$batch}] marked as RECEIVED. Waiting for Manager to Stock-In.");
        }

        return back()->with('success', "PO {$purchaseOrder->po_number} [{$batch}] marked as RECEIVED and ready for Stock-In.");
    }

    public function exportPoCsv()
    {
        $orders = KcPurchaseOrder::with('supplier')->latest()->get();
        $poBatchMap = session('kc_po_batches', []);
        $poMetaMap = $this->readPoMetaMap();

        return response()->stream(function () use ($orders, $poBatchMap, $poMetaMap) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['PO #', 'Batch #', 'Supplier', 'Items Masterlist', 'Total Amount', 'Status']);
            foreach ($orders as $po) {
                $batch = ($this->hasCol('kc_purchase_orders', 'batch_number') && !empty($po->batch_number))
                    ? (string) $po->batch_number
                    : ($poBatchMap[(string) $po->id] ?? '-');
                $raw = strtolower((string) ($poMetaMap[(string) $po->id]['status'] ?? $po->status));
                $st = $raw === 'pending' ? 'PREPARING' : strtoupper($raw);
                fputcsv($out, [$po->po_number, $batch, $po->supplier->name ?? 'N/A', $po->items_summary, number_format((float) $po->total_amount, 2), $st]);
            }
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="kape-carreto-po-masterlist.csv"',
        ]);
    }

    public function exportPoPdf(Request $request)
    {
        $actor = Auth::guard('web')->user();
        $s = (string) $request->query('po_start_date', '');
        $e = (string) $request->query('po_end_date', '');
        $range = ($s !== '' || $e !== '') ? e($s) . ' to ' . e($e ?: $s) : 'All Dates';

        $orders = KcPurchaseOrder::with('supplier')
            ->when($s !== '' || $e !== '', function ($q) use ($s, $e) {
                $a = $s ?: $e;
                $b = $e ?: $s;
                $q->whereBetween('created_at', [min($a, $b) . ' 00:00:00', max($a, $b) . ' 23:59:59']);
            })
            ->latest()
            ->get();

        $poBatchMap = session('kc_po_batches', []);
        $poMetaMap = $this->readPoMetaMap();
        $rows = '';
        foreach ($orders as $po) {
            $batch = ($this->hasCol('kc_purchase_orders', 'batch_number') && !empty($po->batch_number))
                ? (string) $po->batch_number
                : ($poBatchMap[(string) $po->id] ?? '-');
            $raw = strtolower((string) ($poMetaMap[(string) $po->id]['status'] ?? $po->status));
            $st = $raw === 'pending' ? 'PREPARING' : strtoupper($raw);
            $rows .= '<tr><td>' . e($po->po_number) . '</td><td><strong>' . e($batch) . '</strong></td><td>' . e($po->supplier->name ?? 'N/A') . '</td><td>' . e($po->items_summary) . '</td><td>₱' . number_format((float) $po->total_amount, 2) . '</td><td>' . e($st) . '</td><td>[ ] Verified</td></tr>';
        }

        return response($this->printDoc(
            'Purchase Order Masterlist',
            $range,
            $this->cleanName($actor?->name) . ' (' . strtoupper((string) ($actor?->role ?? 'STAFF')) . ')',
            now()->format('M d, Y h:i A'),
            '<table><thead><tr><th>PO #</th><th>Batch #</th><th>Supplier</th><th>Items Masterlist</th><th>Total</th><th>Status</th><th>Delivery Check</th></tr></thead><tbody>' . $rows . '</tbody></table>'
        ));
    }

    public function exportReportCsv(Request $request)
    {
        $products = KcProduct::orderBy('category')->orderBy('name')->get();
        $data = $this->buildReport($request, $products);

        return response()->stream(function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order #', 'Date', 'Staff', 'Menu Item', 'Category', 'Qty', 'Payment', 'Subtotal']);
            foreach ($data['reportRows'] as $r) {
                fputcsv($out, [$r['order_number'], $r['date'], $r['staff_name'], $r['menu_name'], $r['category'], $r['qty'], $r['payment_method'], number_format((float) $r['line_total'], 2)]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Total Qty', $data['reportTotalQty']]);
            fputcsv($out, ['Total Paid', number_format((float) $data['reportTotalPaid'], 2)]);
            fputcsv($out, ['Total Sales', number_format((float) $data['reportTotalSales'], 2)]);
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="kape-carreto-sales-report.csv"',
        ]);
    }

    public function exportReportPdf(Request $request)
    {
        $actor = Auth::guard('web')->user();
        $products = KcProduct::orderBy('category')->orderBy('name')->get();
        $data = $this->buildReport($request, $products);
        $range = ($data['startDate'] !== '' || $data['endDate'] !== '') ? e($data['startDate']) . ' to ' . e($data['endDate']) : 'All Dates';

        $rows = '';
        foreach ($data['reportRows'] as $r) {
            $rows .= '<tr><td>' . e($r['order_number']) . '</td><td>' . e($r['date']) . '</td><td>' . e($r['staff_name']) . '</td><td>' . e($r['menu_name']) . '</td><td>' . e($r['category']) . '</td><td>' . e((string) $r['qty']) . '</td><td>' . e($r['payment_method']) . '</td><td>₱' . number_format((float) $r['line_total'], 2) . '</td></tr>';
        }

        $summary = '<div class="summary">Orders: ' . $data['reportOrdersCount']
            . ' &middot; Items Sold: ' . $data['reportTotalQty']
            . ' &middot; Cash Paid: ₱' . number_format((float) $data['reportTotalPaid'], 2)
            . ' &middot; Total Sales: ₱' . number_format((float) $data['reportTotalSales'], 2) . '</div>';

        return response($this->printDoc(
            'Sales Report',
            $range,
            $this->cleanName($actor?->name) . ' (' . strtoupper((string) ($actor?->role ?? 'STAFF')) . ')',
            now()->format('M d, Y h:i A'),
            $summary . '<table><thead><tr><th>Order #</th><th>Date</th><th>Staff</th><th>Menu Item</th><th>Category</th><th>Qty</th><th>Payment</th><th>Subtotal</th></tr></thead><tbody>' . $rows . '</tbody></table>'
        ));
    }

    private function printDoc(string $title, string $range, string $by, string $ts, string $body): string
    {
        $sys = e(self::SYSTEM_NAME);
        $yr = now()->year;
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . $sys . ' — ' . e($title) . '</title><style>'
            . '@page{size:auto;margin:20mm 14mm 20mm 14mm;}'
            . 'body{font-family:system-ui,-apple-system,sans-serif;color:#24160e;margin:0;}'
            . '.hdr{display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid #3b2112;padding-bottom:10px;margin-bottom:14px;}'
            . '.brand{display:flex;align-items:center;gap:12px;}'
            . '.logo{width:38px;height:38px;border-radius:8px;background:#3b2112;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;}'
            . '.summary{background:#f7f1e7;padding:8px 12px;border-radius:6px;font-size:12px;font-weight:700;margin-bottom:10px;}'
            . 'table{width:100%;border-collapse:collapse;}'
            . 'th,td{border:1px solid #dccbb5;padding:7px 8px;font-size:12px;text-align:left;}'
            . 'th{background:#f3ece1;color:#3b2112;}'
            . '.ftr{position:fixed;bottom:0;left:0;right:0;border-top:1px solid #dccbb5;padding-top:6px;font-size:11px;color:#6f5949;display:flex;justify-content:space-between;background:#fff;}'
            . '.pg::after{content:"Page " counter(page) " of " counter(pages);}'
            . '</style></head><body onload="window.print()">'
            . '<div class="hdr"><div class="brand"><div class="logo">KC</div><div><h2 style="margin:0;font-size:18px;">' . $sys . ' — ' . e($title) . '</h2><div style="font-size:12px;color:#6f5949;">Date Range: ' . $range . '</div></div></div><div style="font-size:11px;color:#6f5949;">' . e($ts) . '</div></div>'
            . $body
            . '<div class="ftr"><span><strong>' . $sys . '</strong> &copy; ' . $yr . ' &middot; Generated by: ' . e($by) . '</span><span>' . e($ts) . ' &middot; <span class="pg"></span></span></div>'
            . '</body></html>';
    }
}