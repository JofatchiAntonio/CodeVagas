<?php

namespace Tests\Feature\Candidate;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class ResumeMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_applying_extracts_the_resume_text_and_computes_the_match(): void
    {
        Storage::fake('cv');

        $user = User::factory()->create(['role' => 'candidate']);
        $candidate = Candidate::create(['user_id' => $user->id]);
        $candidate->skills()->attach(Skill::create(['name' => 'Laravel'])->id);
        $candidate->skills()->attach(Skill::create(['name' => 'PHP'])->id);

        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Empresa de teste',
        ]);
        $company->forceFill([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'slug' => 'empresa-de-teste',
        ])->save();
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Descrição.',
            'requirements' => 'Requisitos.',
            'keywords' => 'PHP, Laravel',
            'work_mode' => 'remote',
            'status' => 'open',
            'moderation_status' => 'approved',
        ]);

        $file = new UploadedFile(
            $this->makeDocx('Currículo profissional com experiência em PHP e Laravel.'),
            'curriculo.docx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            null,
            true,
        );

        $response = $this->actingAs($user)->post(route('candidate.jobs.apply', $job), [
            'resume' => $file,
        ]);

        $response->assertRedirect(route('candidate.applications.my'));

        $candidate->refresh();
        $this->assertNotNull($candidate->resume_path);
        $this->assertStringContainsString('Laravel', (string) $candidate->resume_text);

        $application = Application::where('job_id', $job->id)
            ->where('candidate_id', $candidate->id)
            ->firstOrFail();

        $this->assertSame(100.0, (float) $application->match_percentage);
    }

    private function makeDocx(string $text): string
    {
        $path = tempnam(sys_get_temp_dir(), 'cv').'.docx';

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString(
            'word/document.xml',
            '<?xml version="1.0" encoding="UTF-8"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body><w:p><w:r><w:t>'.htmlspecialchars($text, ENT_XML1).'</w:t></w:r></w:p></w:body>'
            .'</w:document>',
        );
        $zip->close();

        return $path;
    }
}
