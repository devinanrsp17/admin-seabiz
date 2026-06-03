public function up(): void
{
    Schema::table('users', function ($table) {
        $table->string('name')->nullable();
    });
}