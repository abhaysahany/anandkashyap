@extends('emails.layouts.password-reset-shell')

@section('preheader', 'Your Admin Panel password has been reset. Use your new 6-character password to sign in.')

@section('eyebrow', 'Admin Panel Recovery')

@section('heading', 'Admin Account Password Reset')

@section('greeting')
    Hello <strong>{{ $accountName }}</strong>,
@endsection

@section('intro')
    We received a password reset request for your <strong>Anand Kashyap &amp; Associates Admin Panel</strong> account. Use the newly generated credentials below to access the administration workspace.
@endsection

@section('identifier_label', 'Admin Username')

@section('cta_label', 'Sign In to Admin Panel')

@section('security_note')
    <strong>Security Notice:</strong> Please keep these administrator credentials confidential. If you did not request this password reset, inform the Superadmin immediately.
@endsection
