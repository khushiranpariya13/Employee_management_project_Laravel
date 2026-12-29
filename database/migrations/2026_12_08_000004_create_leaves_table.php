<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('leaves', function(Blueprint $t){$t->id();$t->foreignId('employee_id')->constrained()->cascadeOnDelete();$t->string('leave_type');$t->date('start_date');$t->date('end_date');$t->text('reason');$t->enum('status',['Pending','Approved','Rejected'])->default('Pending');$t->timestamps();});} public function down(): void {Schema::dropIfExists('leaves');} };
