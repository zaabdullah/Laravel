<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_student_is_saved_and_redirected_back_to_the_form(): void
    {
        $response = $this->post(route('student.store'), [
            'Name' => 'Amina Khan',
            'FatherName' => 'Omar Khan',
            'Email' => 'amina@example.com',
            'Phone' => '555-0100',
            'job' => 'Student',
            'Address' => '123 Main Street',
        ]);

        $response->assertRedirect(route('student.create'));
        $response->assertSessionHas('success', 'Student saved successfully.');
        $this->assertDatabaseHas('student', ['Email' => 'amina@example.com']);
    }

    public function test_missing_name_and_invalid_email_are_rejected(): void
    {
        $response = $this->from(route('student.create'))->post(route('student.store'), [
            'Name' => '',
            'FatherName' => 'Omar Khan',
            'Email' => 'not-an-email',
            'Phone' => '555-0100',
            'job' => 'Student',
            'Address' => '123 Main Street',
        ]);

        $response->assertRedirect(route('student.create'));
        $response->assertSessionHasErrors(['Name', 'Email']);
        $this->assertDatabaseCount('student', 0);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $this->post(route('student.store'), [
            'Name' => 'Amina Khan',
            'FatherName' => 'Omar Khan',
            'Email' => 'amina@example.com',
            'Phone' => '555-0100',
            'job' => 'Student',
            'Address' => '123 Main Street',
        ]);

        $response = $this->from(route('student.create'))->post(route('student.store'), [
            'Name' => 'Amina Khan',
            'FatherName' => 'Omar Khan',
            'Email' => 'amina@example.com',
            'Phone' => '555-0100',
            'job' => 'Student',
            'Address' => '123 Main Street',
        ]);

        $response->assertRedirect(route('student.create'));
        $response->assertSessionHasErrors(['Email']);
        $this->assertDatabaseCount('student', 1);
    }
}
