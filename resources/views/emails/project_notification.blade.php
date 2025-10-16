<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تم تعيينك إلى مهمة جديدة</title>
</head>
<body>
    <h1>مرحباً {{ $userName }}</h1>

    <p>تم تعيينك إلى المهمة التالية:</p>

    <h2>{{ $taskName }}</h2>

    <p>يرجى إنجاز المهمة قبل {{ \Carbon\Carbon::parse($dueDate)->format('Y-m-d') }}.</p>

    <p>
        <a href="{{ url('/tasks/' . $taskId) }}">عرض المهمة</a>
    </p>

    <p>شكراً لاستخدامك نظام إدارة المشاريع.</p>
</body>
</html>
