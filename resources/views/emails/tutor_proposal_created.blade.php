@component('mail::message')
# New Tutor Proposal Created

Dear {{ $parent->name }},

A new tutor proposal has been created for your children.

**Tutor:** {{ $tutor->name }}
**Parent:** {{ $parent->name }}

## Students:

@foreach($students as $student)
- **Name:** {{ $student->student_name }}
- **Class:** {{ $student->divisionEmail->class_name }}
@endforeach

Thank you for using our service.

Best regards,
{{ config('app.name') }}
@endcomponent
