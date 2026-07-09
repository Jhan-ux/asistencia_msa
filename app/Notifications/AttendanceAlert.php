<?php

namespace App\Notifications;

use App\Models\Attendance;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AttendanceAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Attendance $attendance,
        public string $type
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if ($notifiable->email_verified_at) {
            $channels[] = 'mail';
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $employee = $this->attendance->employee;
        $subject = match($this->type) {
            'late' => '⚠️ Llegaste tarde - MSA Automotriz',
            'missing_entry' => '❌ No registraste entrada - MSA Automotriz',
            'missing_exit' => '❌ No registraste salida - MSA Automotriz',
            'approved' => '✅ Solicitud aprobada - MSA Automotriz',
            default => 'Notificación de asistencia - MSA Automotriz',
        };

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Hola ' . ($employee?->first_name ?? $notifiable->name))
            ->line($this->getMessage())
            ->action('Ver detalles', url('/admin'))
            ->line('Gracias por usar el sistema de asistencia MSA Automotriz.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'attendance_id' => $this->attendance->id,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'date' => $this->attendance->date->toDateString(),
        ];
    }

    protected function getMessage(): string
    {
        return match($this->type) {
            'late' => 'Has registrado tu entrada con retraso el día ' . $this->attendance->date->toDateString() . '.',
            'missing_entry' => 'No has registrado tu entrada el día de hoy.',
            'missing_exit' => 'No has registrado tu salida el día de hoy.',
            'approved' => 'Tu solicitud ha sido aprobada.',
            default => 'Notificación del sistema de asistencia.',
        };
    }
}