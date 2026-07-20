<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Group;
use App\Models\JobLevel;
use App\Models\JobPosition;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_belongs_to_group_and_has_organizations(): void
    {
        $group = Group::factory()->create(['name' => 'Complete Selular']);
        $company = Company::factory()->for($group)->create(['name' => 'PT Media Selular Indonesia']);
        $organization = Organization::factory()->for($company)->create(['name' => 'DISTRIBUTION SALES']);
        $position = JobPosition::factory()->for($company)->create(['name' => 'MT SALES TECNO']);
        $level = JobLevel::factory()->create(['name' => 'STAFF']);

        $this->assertTrue($company->group->is($group));
        $this->assertTrue($organization->company->is($company));
        $this->assertTrue($position->company->is($company));
        $this->assertSame('STAFF', $level->name);
        $this->assertCount(1, $company->organizations);
    }
}
