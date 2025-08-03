<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class TutorProposalCreated extends Mailable
{
    use Queueable, SerializesModels;
    public $tutor, $parent, $students;

    /**
     * Create a new message instance.
     */
    public function __construct(User $tutor, User $parent, $students)
    {
        $this->tutor = $tutor;
        $this->parent = $parent;
        $this->students = $students;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from(env('MAIL_FROM_ADDRESS'), config('app.name'))  // Set the "from" email address and name
            ->to($this->tutor->email, $this->tutor->name)      // Set the "to" email address and name
            ->subject('New Tutor Proposal Created')             // Set the subject of the email
            ->markdown('emails.tutor_proposal_created');
    }


}
