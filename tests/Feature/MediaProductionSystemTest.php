<?php

namespace Tests\Feature;

use App\Models\Brief;
use App\Models\MediaDraft;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaProductionSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $landingResponse = $this->get('/');
        $landingResponse->assertStatus(200);
        $landingResponse->assertSee('Masuk ke Sistem');

        $protectedResponse = $this->get(route('designer.dashboard'));
        $protectedResponse->assertRedirect(route('login'));
    }

    public function test_user_can_login_with_seeded_credentials(): void
    {
        $loginPage = $this->get(route('login'));
        $loginPage->assertStatus(200);
        $loginPage->assertSee(route('login.demo'));

        $demoPage = $this->get(route('login.demo'));
        $demoPage->assertStatus(200);
        $demoPage->assertSee('admin@himpunan.or.id');

        $response = $this->post(route('login.post'), [
            'email' => 'designer@himpunan.or.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('designer.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_requester_can_submit_brief_and_generate_draft(): void
    {
        $panitia = User::where('role', 'requester')->first();

        $response = $this->actingAs($panitia)->post(route('requester.store'), [
            'event_title' => 'Workshop UI/UX Design System 2026',
            'raw_brief_text' => "Acara: Workshop UI/UX Design System\nTanggal: 12 Desember 2026\nPembicara: Senior Product Designer\nNarahubung: WhatsApp 0812-3344-5566",
        ]);

        $response->assertRedirect(route('requester.history'));
        $this->assertDatabaseHas('briefs', [
            'event_title' => 'Workshop UI/UX Design System 2026',
            'status' => 'completed',
        ]);

        $brief = Brief::where('event_title', 'Workshop UI/UX Design System 2026')->first();
        $this->assertNotNull($brief->latestDraft);
        $this->assertEquals('PENDING_REVIEW', $brief->latestDraft->approval_status);

        // Verify JSON Output Contract Schema
        $json = $brief->latestDraft->ai_output_json;
        $this->assertArrayHasKey('job_id', $json);
        $this->assertArrayHasKey('event_metadata', $json);
        $this->assertArrayHasKey('branding_rules_applied', $json);
        $this->assertArrayHasKey('visual_slides_layout', $json);
        $this->assertArrayHasKey('social_media_caption', $json);
        $this->assertEquals('PENDING_REVIEW', $json['workflow_status']);
    }

    public function test_incomplete_brief_triggers_fallback_guardrail(): void
    {
        $panitia = User::where('role', 'requester')->first();

        // Brief missing date
        $response = $this->actingAs($panitia)->post(route('requester.store'), [
            'event_title' => 'Acara Tanpa Tanggal Yang Jelas',
            'raw_brief_text' => 'Deskripsi kegiatan kumpul santai bersama anggota.',
        ]);

        $this->assertDatabaseHas('briefs', [
            'event_title' => 'Acara Tanpa Tanggal Yang Jelas',
            'status' => 'incomplete_data',
        ]);
    }

    public function test_designer_can_approve_draft_hitl(): void
    {
        $designer = User::where('role', 'designer')->first();
        $draft = MediaDraft::where('approval_status', 'PENDING_REVIEW')->first();

        $response = $this->actingAs($designer)->post(route('designer.approve', $draft), [
            'designer_feedback' => 'Approved by Lead Designer.',
        ]);

        $response->assertRedirect(route('designer.detail', $draft));
        $draft->refresh();
        $this->assertEquals('APPROVED', $draft->approval_status);
        $this->assertEquals($designer->id, $draft->reviewed_by);
    }

    public function test_designer_can_export_approved_draft(): void
    {
        $designer = User::where('role', 'designer')->first();
        $draft = MediaDraft::where('approval_status', 'APPROVED')->first();

        $responseJson = $this->actingAs($designer)->get(route('designer.export', [$draft, 'json']));
        $responseJson->assertStatus(200);

        $responseMd = $this->actingAs($designer)->get(route('designer.export', [$draft, 'markdown']));
        $responseMd->assertStatus(200);
    }

    public function test_requester_can_submit_brief_with_tone_and_generate_multichannel_copy(): void
    {
        $panitia = User::where('role', 'requester')->first();

        $response = $this->actingAs($panitia)->post(route('requester.store'), [
            'event_title' => 'Webinar AI for Students 2026',
            'raw_brief_text' => "Acara: Webinar AI for Students\nTanggal: 20 November 2026\nNarahubung: 0812-9988-7766\nPembicara: AI Researcher",
            'tone' => 'formal_academic',
        ]);

        $response->assertRedirect(route('requester.history'));
        $brief = Brief::where('event_title', 'Webinar AI for Students 2026')->first();
        $this->assertEquals('formal_academic', $brief->tone);

        $caption = $brief->latestDraft->ai_output_json['social_media_caption'];
        $this->assertArrayHasKey('whatsapp_broadcast', $caption);
        $this->assertArrayHasKey('linkedin_post', $caption);
        $this->assertNotEmpty($caption['whatsapp_broadcast']);
        $this->assertNotEmpty($caption['linkedin_post']);
    }

    public function test_requester_can_revise_and_resubmit_rejected_brief(): void
    {
        $panitia = User::where('role', 'requester')->first();
        $designer = User::where('role', 'designer')->first();

        // 1. Submit initial brief
        $this->actingAs($panitia)->post(route('requester.store'), [
            'event_title' => 'Initial Hackathon 2026',
            'raw_brief_text' => "Acara: Initial Hackathon\nTanggal: 15 Desember 2026\nNarahubung: 0812-1111-2222",
        ]);

        $brief = Brief::where('event_title', 'Initial Hackathon 2026')->first();
        $initialDraft = $brief->latestDraft;

        // 2. Designer rejects draft
        $this->actingAs($designer)->post(route('designer.reject', $initialDraft), [
            'designer_feedback' => 'Tolong tambahkan target peserta spesifik.',
        ]);

        $initialDraft->refresh();
        $this->assertEquals('REJECTED', $initialDraft->approval_status);

        // 3. Requester visits revision page
        $revisionPage = $this->actingAs($panitia)->get(route('requester.revise', $brief));
        $revisionPage->assertStatus(200);

        // 4. Requester submits revision
        $resubmitResponse = $this->actingAs($panitia)->post(route('requester.revise.post', $brief), [
            'event_title' => 'Initial Hackathon 2026 (Revised)',
            'raw_brief_text' => "Acara: Initial Hackathon 2026 (Revised)\nTanggal: 15 Desember 2026\nTarget: Mahasiswa Semester 3 ke atas\nNarahubung: 0812-1111-2222",
            'tone' => 'persuasive_urgent',
        ]);

        $resubmitResponse->assertRedirect(route('requester.show', $brief));

        $brief->refresh();
        $this->assertEquals(2, $brief->mediaDrafts()->count());
        $this->assertEquals('PENDING_REVIEW', $brief->latestDraft->approval_status);
        $this->assertEquals('persuasive_urgent', $brief->tone);
    }

    public function test_admin_can_access_guidelines_and_settings(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.guidelines'));
        $response->assertStatus(200);

        $responseSettings = $this->actingAs($admin)->get(route('admin.settings'));
        $responseSettings->assertStatus(200);
    }

    public function test_requester_can_delete_own_brief_history(): void
    {
        $panitia = User::where('role', 'requester')->first();

        $brief = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Brief to be deleted by requester',
            'raw_brief_text' => 'Brief content to be deleted',
            'status' => 'completed',
        ]);

        MediaDraft::create([
            'brief_id' => $brief->id,
            'ai_output_json' => ['job_id' => 'JOB-DEL-REQ'],
            'approval_status' => 'PENDING_REVIEW',
        ]);

        $response = $this->actingAs($panitia)->delete(route('requester.destroy', $brief));

        $response->assertRedirect(route('requester.history'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('briefs', ['id' => $brief->id]);
        $this->assertDatabaseMissing('media_drafts', ['brief_id' => $brief->id]);
    }

    public function test_requester_cannot_delete_other_user_brief(): void
    {
        $panitia = User::where('role', 'requester')->first();
        $otherUser = User::factory()->create(['role' => 'requester']);

        $brief = Brief::create([
            'user_id' => $otherUser->id,
            'event_title' => 'Other user brief',
            'raw_brief_text' => 'Other content',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($panitia)->delete(route('requester.destroy', $brief));

        $response->assertStatus(403);
        $this->assertDatabaseHas('briefs', ['id' => $brief->id]);
    }

    public function test_designer_can_delete_draft_history(): void
    {
        $designer = User::where('role', 'designer')->first();
        $panitia = User::where('role', 'requester')->first();

        $brief = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Brief to be deleted by designer',
            'raw_brief_text' => 'Brief content',
            'status' => 'completed',
        ]);

        $draft = MediaDraft::create([
            'brief_id' => $brief->id,
            'ai_output_json' => ['job_id' => 'JOB-DEL-DES'],
            'approval_status' => 'PENDING_REVIEW',
        ]);

        $response = $this->actingAs($designer)->delete(route('designer.destroy', $draft));

        $response->assertRedirect(route('designer.dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('briefs', ['id' => $brief->id]);
        $this->assertDatabaseMissing('media_drafts', ['id' => $draft->id]);
    }

    public function test_admin_can_delete_any_history(): void
    {
        $admin = User::where('role', 'admin')->first();
        $panitia = User::where('role', 'requester')->first();

        $brief = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Brief to be deleted by admin',
            'raw_brief_text' => 'Brief content',
            'status' => 'completed',
        ]);

        $draft = MediaDraft::create([
            'brief_id' => $brief->id,
            'ai_output_json' => ['job_id' => 'JOB-DEL-ADM'],
            'approval_status' => 'APPROVED',
        ]);

        // Admin can delete via requester.destroy
        $response = $this->actingAs($admin)->delete(route('requester.destroy', $brief));

        $response->assertRedirect(route('requester.history'));
        $this->assertDatabaseMissing('briefs', ['id' => $brief->id]);
        $this->assertDatabaseMissing('media_drafts', ['id' => $draft->id]);
    }

    public function test_requester_can_clear_all_own_brief_history(): void
    {
        $panitia = User::where('role', 'requester')->first();
        $otherUser = User::factory()->create(['role' => 'requester']);

        $brief1 = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Panitia Brief 1',
            'raw_brief_text' => 'Content 1',
            'status' => 'completed',
        ]);

        $brief2 = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Panitia Brief 2',
            'raw_brief_text' => 'Content 2',
            'status' => 'completed',
        ]);

        $otherBrief = Brief::create([
            'user_id' => $otherUser->id,
            'event_title' => 'Other User Brief',
            'raw_brief_text' => 'Other Content',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($panitia)->delete(route('requester.destroyAll'));

        $response->assertRedirect(route('requester.history'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('briefs', ['id' => $brief1->id]);
        $this->assertDatabaseMissing('briefs', ['id' => $brief2->id]);
        $this->assertDatabaseHas('briefs', ['id' => $otherBrief->id]);
    }

    public function test_designer_can_clear_all_draft_and_brief_history(): void
    {
        $designer = User::where('role', 'designer')->first();
        $panitia = User::where('role', 'requester')->first();

        $brief = Brief::create([
            'user_id' => $panitia->id,
            'event_title' => 'Brief to be cleared',
            'raw_brief_text' => 'Content',
            'status' => 'completed',
        ]);

        MediaDraft::create([
            'brief_id' => $brief->id,
            'ai_output_json' => ['job_id' => 'JOB-CLEAR-ALL'],
            'approval_status' => 'PENDING_REVIEW',
        ]);

        $response = $this->actingAs($designer)->delete(route('designer.destroyAll'));

        $response->assertRedirect(route('designer.dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('briefs', 0);
        $this->assertDatabaseCount('media_drafts', 0);
    }

    public function test_all_five_requester_divisions_are_seeded_and_can_switch_role_and_submit_brief(): void
    {
        foreach (User::REQUESTER_DIVISIONS as $division) {
            $user = User::where('role', 'requester')->where('division', $division)->first();
            $this->assertNotNull($user, "User for division {$division} should be seeded.");
            $this->assertEquals(strtolower($division).'@himpunan.or.id', $user->email);

            $switchResponse = $this->post(route('switch.role'), [
                'role' => "requester:{$division}",
            ]);
            $switchResponse->assertRedirect(route('requester.create'));
            $this->assertAuthenticatedAs($user);

            $briefResponse = $this->actingAs($user)->post(route('requester.store'), [
                'event_title' => "Kegiatan Divisi {$division}",
                'raw_brief_text' => "Acara: Kegiatan Divisi {$division}\nTanggal: 25 Desember 2026\nNarahubung: 0812-0000-0001",
            ]);
            $briefResponse->assertRedirect(route('requester.history'));

            $this->assertDatabaseHas('briefs', [
                'user_id' => $user->id,
                'event_title' => "Kegiatan Divisi {$division}",
                'division' => $division,
            ]);
        }
    }
}
