
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->foreignId('person_id')
                ->unique()
                ->constrained('persons')
                ->cascadeOnDelete();

            $table->string('employee_number')->nullable()->unique();
            $table->date('join_date')->nullable();
            $table->enum('employment_status', [
                'active',
                'inactive',
                'resigned',
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
