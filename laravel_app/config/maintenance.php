<?php

return [
    'minimum_free_disk_gb' => (float) env('MAINTENANCE_MIN_FREE_DISK_GB', 10),
    'chatbot_log_days' => (int) env('CHATBOT_LOG_RETENTION_DAYS', 90),
    'conversation_days' => (int) env('CONVERSATION_RETENTION_DAYS', 180),
    'contact_message_days' => (int) env('CONTACT_MESSAGE_RETENTION_DAYS', 365),
    'failed_job_days' => (int) env('FAILED_JOB_RETENTION_DAYS', 30),
    'session_grace_days' => (int) env('SESSION_RETENTION_GRACE_DAYS', 7),
];
