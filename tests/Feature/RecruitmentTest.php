<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RecruitmentTest extends TestCase {
    use RefreshDatabase;
    public function test_recruitment_workflow(): void {
        $company = $this->postJson('/recruitment/companies',['name'=>'Example Co'])->assertCreated()->json('id');
        $candidate = $this->postJson('/recruitment/candidates',['name'=>'Candidate','email'=>'candidate@example.test'])->assertCreated()->json('id');
        $cv = $this->postJson('/recruitment/cvs',['candidate_id'=>$candidate,'label'=>'Main','content'=>'Engineering experience'])->assertCreated()->json('id');
        $job = $this->postJson('/recruitment/jobs',['company_id'=>$company,'title'=>'Engineer','description'=>'Build products','location'=>'Remote','work_mode'=>'remote','employment_type'=>'full_time','currency'=>'USD','status'=>'published'])->assertCreated()->json('id');
        $this->getJson('/recruitment/jobs?q=Engineer')->assertOk()->assertJsonCount(1,'data');
        $payload = ['job_post_id'=>$job,'candidate_id'=>$candidate,'candidate_cv_id'=>$cv,'cover_letter'=>'Interested'];
        $application = $this->postJson('/recruitment/applications',$payload)->assertCreated()->json('id');
        $this->postJson('/recruitment/applications',$payload)->assertConflict();
        $this->patchJson('/recruitment/applications/'.$application,['status'=>'interview'])->assertOk();
        $interview = $this->postJson('/recruitment/interviews',['application_id'=>$application,'scheduled_at'=>'2028-01-10 10:00:00','location'=>'Online','type'=>'online'])->assertCreated()->json('id');
        $this->patchJson('/recruitment/interviews/'.$interview,['feedback'=>'Completed'])->assertOk();
        $this->patchJson('/recruitment/applications/'.$application,['status'=>'hired'])->assertOk();
        $this->assertDatabaseCount('application_events',3);
    }
}
