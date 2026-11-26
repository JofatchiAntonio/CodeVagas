<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            if (! Schema::hasColumn('companies', 'verification_status')) {
                $table->enum('verification_status', ['unverified', 'pending', 'verified', 'rejected'])
                    ->default('unverified')
                    ->after('logo_path');
            }

            if (! Schema::hasColumn('companies', 'verification_notes')) {
                $table->text('verification_notes')->nullable()->after('verification_status');
            }

            if (! Schema::hasColumn('companies', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verification_notes');
            }

            if (! Schema::hasColumn('companies', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('verified_at');
            }

            foreach (['sector', 'company_size', 'headquarters', 'tagline'] as $column) {
                if (! Schema::hasColumn('companies', $column)) {
                    $table->string($column)->nullable()->after('website');
                }
            }

            if (! Schema::hasColumn('companies', 'founded_year')) {
                $table->unsignedSmallInteger('founded_year')->nullable()->after('tagline');
            }
        });

        // Empresas já registadas não são auto-verificadas: precisam de passar
        // pelo mesmo fluxo de verificação das novas contas.

        foreach (DB::table('companies')->whereNull('slug')->get(['id', 'company_name']) as $company) {
            $base = Str::slug($company->company_name ?: 'empresa') ?: 'empresa';
            $slug = $base;
            $suffix = 2;

            while (DB::table('companies')->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            DB::table('companies')->where('id', $company->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            $table->dropColumn([
                'verification_status',
                'verification_notes',
                'verified_at',
                'slug',
                'sector',
                'company_size',
                'headquarters',
                'tagline',
                'founded_year',
            ]);
        });
    }
};
