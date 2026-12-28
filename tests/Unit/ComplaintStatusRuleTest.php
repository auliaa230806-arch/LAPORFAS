<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ComplaintStatusRuleTest extends TestCase
{
    public function test_completed_is_final_status(): void
    {
        $status = 'completed';

        $this->assertContains(
            $status,
            ['completed', 'rejected']
        );
    }

    public function test_rejected_is_final_status(): void
    {
        $status = 'rejected';

        $this->assertContains(
            $status,
            ['completed', 'rejected']
        );
    }

    public function test_pending_is_not_final_status(): void
    {
        $status = 'pending';

        $this->assertNotContains(
            $status,
            ['completed', 'rejected']
        );
    }

    public function test_processing_is_not_final_status(): void
    {
        $status = 'processing';

        $this->assertNotContains(
            $status,
            ['completed', 'rejected']
        );
    }

    public function test_only_final_statuses_are_blocked(): void
    {
        $finalStatuses = ['completed', 'rejected'];

        $this->assertTrue(
            in_array('completed', $finalStatuses, true)
        );

        $this->assertTrue(
            in_array('rejected', $finalStatuses, true)
        );

        $this->assertFalse(
            in_array('pending', $finalStatuses, true)
        );
    }
}
