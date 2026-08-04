<?php

namespace App\Mail;

use App\Model\T_Karyawan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KaryawanCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $karyawan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(T_Karyawan $karyawan)
    {
        $this->karyawan = $karyawan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Selamat Datang - Data Karyawan Telah Didaftarkan')
                    ->view('emails.karyawan_created');
    }
}
