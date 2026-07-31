<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; border: 1px solid #eee; border-radius: 8px; max-width: 600px; }
        .field { margin-bottom: 12px; }
        .label { font-weight: bold; color: #555; }
        .message-box { background: #f9f9f9; padding: 15px; border-left: 4px solid #0284c7; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Contact Form Message</h2>
        
        <div class="field">
            <span class="label">Name:</span> {{ $data['name'] }}
        </div>
        <div class="field">
            <span class="label">Email:</span> {{ $data['email'] }}
        </div>
        <div class="field">
            <span class="label">Subject:</span> {{ $data['subject'] }}
        </div>
        
        <div class="field">
            <span class="label">Message:</span>
            <div class="message-box">
                {!! nl2br(e($data['message'])) !!}
            </div>
        </div>
        <div class="card">
    <h2>Send a message</h2>
    
    @if (session('status'))
        <p class="section-copy" style="padding: 12px 14px; background: #e0f2fe; color: #0369a1; border-radius: 6px; margin-bottom: 12px;">
            {{ session('status') }}
        </p>
    @endif

    <form class="contact-form" method="post" action="{{ url('/contact') }}">
        @csrf
        <input type="text" name="name" placeholder="Your name" value="{{ old('name') }}" required>
        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

        <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

        <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
        @error('subject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

        <textarea name="message" placeholder="Type here" required>{{ old('message') }}</textarea>
        @error('message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

        <button class="button button-primary" type="submit">Send Message</button>
    </form>
</div>
    </div>
</body>
</html>