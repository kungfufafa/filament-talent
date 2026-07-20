<?php

namespace Tests\Feature;

use App\Models\AttendanceSummary;
use App\Models\Employee;
use App\Models\FreelanceEngagement;
use App\Models\Training;
use App\Models\TrainingParticipant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_participants_and_attendance_summaries(): void
    {
        $employee = Employee::factory()->create();
        $training = Training::factory()->create(['title' => 'Company Culture 2026']);

        TrainingParticipant::factory()->for($training)->for($employee)->create([
            'score' => 9.5,
        ]);

        AttendanceSummary::factory()->for($employee)->create([
            'period' => 'JULI 2024',
            'late_in_count' => 2,
        ]);

        FreelanceEngagement::factory()->create([
            'name' => 'Freelance Tester',
            'engagement_type' => 'freelance',
        ]);

        $this->assertCount(1, $training->participants);
        $this->assertDatabaseHas('attendance_summaries', [
            'employee_id' => $employee->id,
            'period' => 'JULI 2024',
            'late_in_count' => 2,
        ]);
        $this->assertDatabaseHas('freelance_engagements', [
            'name' => 'Freelance Tester',
        ]);
    }
}
