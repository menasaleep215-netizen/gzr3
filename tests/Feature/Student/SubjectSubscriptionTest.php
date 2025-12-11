<?php

use App\Models\EducationalStage;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectSubscription;

function createStudentWithRelations(): Student
{
    $stage = EducationalStage::create([
        'name' => 'المرحلة الابتدائية',
    ]);

    $class = SchoolClass::create([
        'name' => 'الصف الأول',
        'educational_stage_id' => $stage->id,
    ]);

    return Student::create([
        'student_id' => 'STU-0001',
        'name' => 'طالب اختباري',
        'birth_date' => '2010-01-01',
        'gender' => 'male',
        'address' => 'عنوان تجريبي',
        'guardian_name' => 'ولي الأمر',
        'guardian_phone' => '0500000000',
        'guardian_email' => null,
        'medical_notes' => null,
        'enrollment_date' => '2024-01-01',
        'status' => 'active',
        'national_id' => null,
        'photo' => null,
        'educational_stage_id' => $stage->id,
        'school_class_id' => $class->id,
        'is_active' => true,
    ]);
}

function createSubject(): Subject
{
    return Subject::create([
        'name' => 'رياضيات',
        'code' => 'MATH-101',
        'order' => 0,
        'is_active' => true,
    ]);
}

test('student can subscribe to a subject', function () {
    $student = createStudentWithRelations();
    $subject = createSubject();

    $this->actingAs($student, 'student');

    $response = $this->post(route('student.subjects.subscribe', ['subject' => $subject->id]), [
        'message' => 'أرغب بالاشتراك في المادة',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('subject_subscriptions', [
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'status' => 'pending',
    ]);
});

test('student cannot subscribe to the same subject twice', function () {
    $student = createStudentWithRelations();
    $subject = createSubject();

    SubjectSubscription::create([
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'status' => 'pending',
    ]);

    $this->actingAs($student, 'student');

    $response = $this->post(route('student.subjects.subscribe', ['subject' => $subject->id]), [
        'message' => 'طلب مكرر',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHas('error');

    $this->assertDatabaseCount('subject_subscriptions', 1);
});

test('guest cannot subscribe and is redirected', function () {
    $subject = createSubject();

    $response = $this->post(route('student.subjects.subscribe', ['subject' => $subject->id]), [
        'message' => 'طلب بدون تسجيل',
    ]);

    $response->assertStatus(302);
    $this->assertGuest('student');
});