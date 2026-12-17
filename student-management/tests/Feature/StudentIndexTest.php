<?php

namespace Tests\Feature;

use App\Models\student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_report_shows_an_empty_state_when_there_are_no_students(): void
    {
        $response = $this->get(route('student.index'));

        $response->assertOk();
        $response->assertSee('تر اوسه د زده‌کوونکو معلومات نه دي ثبت شوي.');
        $response->assertSee('د زده‌کوونکو عمومي راپور');
    }

    public function test_student_report_lists_registered_students_and_total_count(): void
    {
        student::create([
            'Name' => 'Amina Khan',
            'FatherName' => 'Omar Khan',
            'Email' => 'amina@example.com',
            'Phone' => '555-0100',
            'job' => 'Student',
            'Address' => '123 Main Street',
        ]);

        $response = $this->get(route('student.index'));

        $response->assertOk();
        $response->assertSee('Amina Khan');
        $response->assertSee('Omar Khan');
        $response->assertSee('amina@example.com');
        $response->assertSee('555-0100');
        $response->assertSee('Student');
        $response->assertSee('123 Main Street');
        $response->assertSee('<strong>1</strong>', false);
    }
}
