<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BrandStorefrontTest extends TestCase
{
    public function test_editorial_pages_have_headings_and_sitemap_entries(): void
    {
        foreach (['home', 'about', 'philosophy', 'products', 'ashvattha', 'ritual', 'contact',
            'terms', 'privacy', 'shipping', 'returns', 'faq', 'safety'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('<h1', false);
        }

        $this->get(route('sitemap'))->assertOk()->assertSee(route('ashvattha'));
        $this->get(route('ashvattha'))->assertSee('₹1,099');
    }

    public function test_contact_form_sends_a_valid_enquiry(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();

        $this->from(route('contact'))->post(route('contact.post'), [
            'name' => 'Synthetic Customer',
            'email' => 'customer@example.com',
            'subject' => 'Distribution enquiry',
            'message' => 'A synthetic message for the contact form test.',
        ])->assertRedirect(route('contact'))->assertSessionHas('contact_success');

        Mail::assertSent(ContactMail::class, function (ContactMail $mail) {
            return $mail->hasTo('aushveraglobalbiz1718@gmail.com')
                && $mail->contactData['subject'] === 'Distribution enquiry';
        });
    }

    public function test_contact_form_reports_delivery_failure(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::shouldReceive('to')->once()->with('aushveraglobalbiz1718@gmail.com')
            ->andThrow(new \RuntimeException('Synthetic transport failure'));

        $this->from(route('contact'))->post(route('contact.post'), [
            'name' => 'Synthetic Customer',
            'email' => 'customer@example.com',
            'subject' => 'Support enquiry',
            'message' => 'A synthetic message for the failed delivery test.',
        ])->assertRedirect(route('contact'))->assertSessionHasErrors('delivery')
            ->assertSessionMissing('contact_success');
    }
}
