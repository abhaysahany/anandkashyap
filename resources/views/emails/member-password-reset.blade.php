@extends('emails.layouts.password-reset-shell')

@section('preheader', 'Your Member Portal password has been reset. Use your new 6-character password to sign in.')

@section('eyebrow', 'Member Portal Recovery')

@section('heading', 'Member Portal Password Reset')

@section('greeting')
    Dear <strong>{{ $accountName }}</strong>,
@endsection

@section('intro')
    Your password for the <strong>Anand Kashyap &amp; Associates Member Portal</strong> has been reset. Please sign in with your registered mobile number and the temporary password below to check your case summaries and payments.
@endsection

@section('identifier_label', 'Registered Mobile')

@section('cta_label', 'Sign In to Member Portal')

@section('security_note')
    <strong>Helpful Tip:</strong> After signing in, you can set your own password anytime from the <strong>Change Password</strong> option in the Member Portal sidebar. For assistance, contact Chambers at +91 941-144-5070.
@endsection
