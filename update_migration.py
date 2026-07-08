import sys

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Finance/database/migrations/2026_06_30_160603_create_finance_invoices_table.php'

try:
    with open(filepath, 'r') as f:
        content = f.read()

    new_up = """    public function up(): void
    {
        Schema::create('finance_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['payable', 'receivable']); // payable = utang (A/P), receivable = piutang (A/R)
            $table->string('invoice_number')->nullable();
            $table->string('contact_name')->nullable(); // nama supplier atau customer
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status')->default('unpaid'); // unpaid, partial, paid
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        
        // Add branch_id to existing tables if possible, but for safety we'll use a new migration for alters
    }"""
    
    # We will use simple replace for up and down methods
    import re
    content = re.sub(r'public function up\(\): void\s*\{.*?\}(?=\s*public function down)', new_up + "\n", content, flags=re.DOTALL)
    
    with open(filepath, 'w') as f:
        f.write(content)
        
    print("Migration updated successfully.")
except Exception as e:
    print(f"Error: {e}")

