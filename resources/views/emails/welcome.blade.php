<x-mail::message>
# Welcome, {{ $name }}!

Thank you for joining our Invoice Generator platform. We're thrilled to have you!

Our goal is to make your invoicing process as simple and efficient as possible. Here's how you can get started:

**1. Create Your First Invoice:**
<x-mail::button :url="url('/invoices/create')">
Create Invoice
</x-mail::button>

**2. Set Up Your Company Profile:**
<x-mail::button :url="url('/profile')">
Edit Profile
</x-mail::button>

If you have any questions or need assistance, please don't hesitate to reach out to our support team.

Thanks,
The **{{ config('app.name') }}** Team
</x-mail::message>