@extends('admin.layouts.admin')

@section('content')
<div style="font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="mb-4">
        <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">SMTP &amp; Email Tester</h1>
        <p style="font-size: 13px; color: #64748B; margin: 0;">Configure Primary &amp; Backup SMTP and send live test emails to verify OTP delivery.</p>
    </div>

    <div class="row g-4">
        {{-- Left: Live Test Email Sender --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Send Test Email</h5>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Recipient Email *</label>
                    <input type="email" id="test_to_email" class="form-control rounded-3" placeholder="e.g. birlahariom11@gmail.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">SMTP Mode</label>
                    <select id="test_mode" class="form-select rounded-3">
                        <option value="auto">Auto Failover (Primary &rarr; Backup)</option>
                        <option value="smtp">Primary SMTP Only ({{ $primary['host'] ?: 'Not set' }})</option>
                        <option value="smtp_backup">Backup SMTP Only ({{ $backup['host'] ?: 'Not set' }})</option>
                    </select>
                </div>
                <button type="button" id="btnSendTestMail" class="btn btn-primary rounded-3 w-100 fw-semibold">
                    Send Test Email
                </button>

                <div id="testMailResult" class="mt-3" style="display:none; border-radius: 10px; padding: 12px; font-size: 13px; word-break: break-word;"></div>

                <div class="mt-4 p-3 rounded-3 small" style="background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
                    <strong>Gmail Tip:</strong> Google App Passwords are always <strong>16 characters</strong> (e.g. <code>abcd efgh ijkl mnop</code>). Make sure 2-Step Verification is ON and copy all 16 characters.
                </div>
            </div>
        </div>

        {{-- Right: Primary & Backup SMTP Settings --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Primary &amp; Backup SMTP Configuration (.env)</h5>
                <form action="{{ route('admin.mail-test.save') }}" method="POST">
                    @csrf
                    <h6 class="fw-bold text-primary mb-2">1. Primary SMTP</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Host</label>
                            <input type="text" name="mail_host" value="{{ $primary['host'] }}" class="form-control form-control-sm rounded-3" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Port</label>
                            <input type="text" name="mail_port" value="{{ $primary['port'] }}" class="form-control form-control-sm rounded-3" placeholder="587">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Encryption</label>
                            <select name="mail_encryption" class="form-select form-select-sm rounded-3">
                                <option value="tls" {{ $primary['encryption'] === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                                <option value="ssl" {{ $primary['encryption'] === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                                <option value="" {{ empty($primary['encryption']) ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="mail_username" value="{{ $primary['username'] }}" class="form-control form-control-sm rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Password {{ $primary['has_password'] ? '(Saved)' : '' }}</label>
                            <input type="password" name="mail_password" class="form-control form-control-sm rounded-3" placeholder="Leave blank to keep">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">From Address</label>
                            <input type="text" name="mail_from_address" value="{{ $primary['from_address'] }}" class="form-control form-control-sm rounded-3">
                        </div>
                    </div>

                    <h6 class="fw-bold text-success mb-2 mt-3">2. Backup SMTP (Auto Failover)</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Backup Host</label>
                            <input type="text" name="backup_host" value="{{ $backup['host'] }}" class="form-control form-control-sm rounded-3" placeholder="e.g. smtp-relay.brevo.com">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Port</label>
                            <input type="text" name="backup_port" value="{{ $backup['port'] ?: '587' }}" class="form-control form-control-sm rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Encryption</label>
                            <select name="backup_encryption" class="form-select form-select-sm rounded-3">
                                <option value="tls" {{ ($backup['encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                                <option value="ssl" {{ ($backup['encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                                <option value="" {{ ($backup['encryption'] ?? 'tls') === '' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Backup Username</label>
                            <input type="text" name="backup_username" value="{{ $backup['username'] }}" class="form-control form-control-sm rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Backup Password {{ $backup['has_password'] ? '(Saved)' : '' }}</label>
                            <input type="password" name="backup_password" class="form-control form-control-sm rounded-3" placeholder="Leave blank to keep">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Backup From</label>
                            <input type="text" name="backup_from_address" value="{{ $backup['from_address'] }}" class="form-control form-control-sm rounded-3">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark rounded-3 px-4 fw-semibold">
                        Save SMTP Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btnSendTestMail').addEventListener('click', function () {
    const btn = this;
    const to = document.getElementById('test_to_email').value.trim();
    const mode = document.getElementById('test_mode').value;
    const box = document.getElementById('testMailResult');

    if (!to) { alert('Please enter recipient email.'); return; }

    btn.disabled = true;
    btn.textContent = 'Sending...';
    box.style.display = 'none';

    fetch("{{ route('admin.mail-test.send') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'Accept': 'application/json'
        },
        body: JSON.stringify({ to_email: to, mode: mode })
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.textContent = 'Send Test Email';
        box.style.display = 'block';
        if (data.success) {
            box.style.background = '#ECFDF5';
            box.style.border = '1px solid #A7F3D0';
            box.style.color = '#065F46';
            box.innerHTML = '<strong>Success:</strong> ' + (data.message || 'Email sent!');
        } else {
            box.style.background = '#FEF2F2';
            box.style.border = '1px solid #FECACA';
            box.style.color = '#991B1B';
            box.innerHTML = '<strong>Failed:</strong> ' + (data.message || 'SMTP Error');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Send Test Email';
        box.style.display = 'block';
        box.style.background = '#FEF2F2';
        box.style.border = '1px solid #FECACA';
        box.style.color = '#991B1B';
        box.textContent = 'Request failed.';
    });
});
</script>
@endsection
