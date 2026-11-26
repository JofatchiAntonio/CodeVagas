<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $public = Storage::disk('public');
        $private = Storage::disk('cv');

        foreach ($public->files('curriculums') as $path) {
            if (! $private->exists($path)) {
                $private->put($path, $public->get($path));
            }

            DB::table('candidates')
                ->where('resume_path', $path)
                ->update(['cv_uploaded_at' => now()]);

            $public->delete($path);
        }
    }

    public function down(): void
    {
        $public = Storage::disk('public');
        $private = Storage::disk('cv');

        foreach ($private->files('curriculums') as $path) {
            if (! $public->exists($path)) {
                $public->put($path, $private->get($path));
            }

            $private->delete($path);
        }
    }
};
