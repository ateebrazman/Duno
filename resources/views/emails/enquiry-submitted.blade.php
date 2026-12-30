New project enquiry received on {{ config('duno.name', 'Duno') }}:

Name: {{ $enquiry->name }}
Email: {{ $enquiry->email }}
Phone / WhatsApp: {{ $enquiry->phone ?: 'Not provided' }}
Business: {{ $enquiry->company ?: 'Not provided' }}
Required Services: {{ implode(', ', $enquiry->needs ?? []) }}
Estimated Scope / Budget: {{ $enquiry->budget ?: 'Not specified' }}
Expected Timeline: {{ $enquiry->timeline ?: 'Not specified' }}

Project Requirements:
{{ $enquiry->message }}
