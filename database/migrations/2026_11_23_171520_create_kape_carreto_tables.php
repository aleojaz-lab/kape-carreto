<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Users: Admin, Manager (1-to-many Cashiers), Cashier/Barista, Customer
        Schema::create('kc_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'manager', 'cashier', 'barista', 'customer'])->default('customer');
            $table->foreignId('manager_id')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->string('void_pin', 6)->nullable(); // Manager PIN for void/refund
            $table->integer('loyalty_stamps')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Cart Locations & System Settings (QR Code upload)
        Schema::create('kc_settings', function (Blueprint $table) {
            $table->id();
            $table->string('cart_location')->default('Calapan Bayan');
            $table->string('qr_image_path')->nullable();
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->timestamps();
        });

        // Shifts (Cashier initial balance, expected cash, actual cash, manager verification)
        Schema::create('kc_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cashier_id')->constrained('kc_users')->cascadeOnDelete();
            $table->string('location')->default('Calapan Bayan');
            $table->decimal('initial_balance', 10, 2);
            $table->decimal('expected_cash', 10, 2)->default(0);
            $table->decimal('closing_cash', 10, 2)->nullable();
            $table->enum('status', ['open', 'closed', 'verified'])->default('open');
            $table->foreignId('verified_by')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        // Menu Products & Promos (Only Manager edits)
        Schema::create('kc_products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10);
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('category')->default('Espresso');
            $table->decimal('price', 10, 2);
            $table->decimal('promo_price', 10, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // Suppliers
        Schema::create('kc_suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_person');
            $table->string('phone');
            $table->text('items_supplied'); // What can be ordered
            $table->timestamps();
        });

        // Inventory with Perishable Expiration Dates
        Schema::create('kc_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('unit'); // kg, cartons, bottles, pcs
            $table->decimal('stock_qty', 10, 2);
            $table->decimal('reorder_level', 10, 2);
            $table->boolean('is_perishable')->default(false);
            $table->date('expiration_date')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('kc_suppliers')->nullOnDelete();
            $table->timestamps();
        });

        // Stock In / Stock Out Logs
        Schema::create('kc_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('kc_inventories')->cascadeOnDelete();
            $table->enum('type', ['stock_in', 'stock_out']);
            $table->decimal('quantity', 10, 2);
            $table->string('remarks')->nullable();
            $table->foreignId('user_id')->constrained('kc_users')->cascadeOnDelete();
            $table->timestamps();
        });

        // Purchase Orders (Cashier creates -> Manager approves -> Auto Stock-In)
        Schema::create('kc_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('supplier_id')->constrained('kc_suppliers')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('kc_users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->text('items_summary');
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending', 'approved', 'delivered', 'rejected'])->default('pending');
            $table->timestamps();
        });

        // Orders & Queue
        Schema::create('kc_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('kc_shifts')->nullOnDelete();
            $table->string('customer_name')->default('Walk-in Customer');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('payment_method', ['cash', 'qr'])->default('cash');
            $table->decimal('amount_tendered', 10, 2)->default(0);
            $table->decimal('change_due', 10, 2)->default(0);
            $table->enum('status', ['pending', 'preparing', 'ready', 'completed', 'voided'])->default('pending');
            $table->string('void_reason')->nullable();
            $table->timestamps();
        });

        // Order Items & Customizations
        Schema::create('kc_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('kc_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('kc_products')->cascadeOnDelete();
            $table->string('product_name');
            $table->string('size')->default('Regular');
            $table->string('temp')->default('Iced');
            $table->string('milk')->default('Fresh Milk');
            $table->string('sweetness')->default('100%');
            $table->integer('extra_shots')->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('line_total', 10, 2);
            $table->timestamps();
        });

        // Admin Audit Trail
        Schema::create('kc_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('kc_users')->nullOnDelete();
            $table->string('user_name');
            $table->string('user_role');
            $table->string('action');
            $table->string('module');
            $table->string('status')->default('Verified');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kc_audit_logs');
        Schema::dropIfExists('kc_order_items');
        Schema::dropIfExists('kc_orders');
        Schema::dropIfExists('kc_purchase_orders');
        Schema::dropIfExists('kc_stock_movements');
        Schema::dropIfExists('kc_inventories');
        Schema::dropIfExists('kc_suppliers');
        Schema::dropIfExists('kc_products');
        Schema::dropIfExists('kc_shifts');
        Schema::dropIfExists('kc_settings');
        Schema::dropIfExists('kc_users');
    }
};