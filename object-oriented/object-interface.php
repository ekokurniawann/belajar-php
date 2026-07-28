<?php 

declare(strict_types=1);

// Contract: any implementation that can send emails
interface EmailSender 
{
  public function send(): void;
}

// Different implementations of the same capability.
class SmtpSender implements EmailSender
{
  public function send(): void 
  {
    echo "Sending email via SMTP", PHP_EOL;
  }
}

class MailgunSender implements EmailSender
{
  public function send(): void
  {
    echo "Sending email via Mailgun", PHP_EOL;
  }
}

class FakeEmailSender implements EmailSender
{
  public function send(): void
  {
    echo "Fake email sent", PHP_EOL;
  }
}

class AwsSesSender implements EmailSender
{
  public function send(): void
  {
    echo "Sending email via AWS SES", PHP_EOL;
  }
}

// UserRegistration collaborates with the EmailSender contract.
// It depends on the capability to send emails,
// not on a specific implementation.
class UserRegistration
{
  public function __construct(
    private EmailSender $sender,
  ){}

  public function register(): void 
  {
    echo "Register user", PHP_EOL;

    $this->sender->send();
  }
}

// Program chooses the implementation.
// UserRegistration never creates its own dependency.
$registration = new UserRegistration(
  new SmtpSender(),
);

$registration->register();

$registration = new UserRegistration(
  new MailgunSender(),
);

$registration->register();

$registration = new UserRegistration(
  new FakeEmailSender(), 
);

$registration->register();

$registration = new UserRegistration(
  new AwsSesSender(), 
);

$registration->register();
