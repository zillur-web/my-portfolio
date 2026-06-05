<h2>New Contact Request</h2>

<p><strong>Name:</strong> {{ $data['name'] }}</p>

<p><strong>Email:</strong> {{ $data['email'] }}</p>

<p><strong>Subject:</strong> {{ $data['subject'] }}</p>

<p><strong>Service:</strong> {{ $data['service'] ?? 'N/A' }}</p>

<p><strong>Message:</strong></p>

<p>{{ $data['message'] }}</p>