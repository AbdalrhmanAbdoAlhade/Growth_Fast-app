<h3>رسالة جديدة من نموذج التواصل</h3>
<p><strong>الاسم:</strong> {{ $messageData->name }}</p>
<p><strong>البريد الإلكتروني:</strong> {{ $messageData->email }}</p>
<p><strong>رقم الهاتف:</strong> {{ $messageData->phone_number ?? '-' }}</p>
<p><strong>الاستفسار:</strong></p>
<p>{{ $messageData->enquiry }}</p>