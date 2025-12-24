<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->string('function'); // الغرض الدوائي من الدواء هل هو مسكن للألم أم خافض حرارة
            $table->string('strength')->nullable();   // تركيز الدواء هل هو 500 ملغ او 1000
            $table->string('manufacturer');   // الشركة المصنعة

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};