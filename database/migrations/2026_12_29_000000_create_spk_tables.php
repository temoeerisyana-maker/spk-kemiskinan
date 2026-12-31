<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 5);
            $t->string('nama');
            $t->enum('jenis', ['benefit', 'cost']);
            $t->decimal('bobot', 5, 2);
        });
        Schema::create('alternatives', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 10);
            $t->string('provinsi');
            $t->string('nama');
            foreach (range(1, 6) as $i) $t->decimal("c$i", 10, 2);
            $t->boolean('contoh')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatives');
        Schema::dropIfExists('criteria');
    }
};
