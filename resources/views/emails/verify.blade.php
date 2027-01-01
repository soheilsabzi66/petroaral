<!doctype html>
<html dir="{{ app()->getLocale()==='fa' ? 'rtl' : 'ltr' }}">
<body style="font-family: Tahoma, Arial; background:#f4f6fa; padding:24px;">
  <div style="max-width:600px;margin:auto;background:#fff;border-radius:8px;padding:24px;border:1px solid #e5e7eb;">
    <h2 style="color:#1e3a8a;">{{ __('messages.verify_subject') }}</h2>
    <p>{{ __('messages.hello') }} {{ $name }},</p>
    <p>{{ __('messages.verify_body') }}</p>
    <p style="text-align:center;margin:24px 0;">
      <a href="{{ $url }}" style="background:#ca8a04;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;">{{ __('messages.verify_button') }}</a>
    </p>
    <p style="color:#6b7280;font-size:12px;">{{ __('messages.verify_ignore') }}</p>
  </div>
</body>
</html>