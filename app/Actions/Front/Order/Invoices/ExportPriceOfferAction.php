<?php

namespace App\Actions\Front\Order\Invoices;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\Invoice;
use App\Notifications\PricesOfferIssuedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Lorisleiva\Actions\Concerns\AsAction;
use PDF;

class ExportPriceOfferAction
{
    use AsAction;

    public function handle($id)
    {
        $invoice = Invoice::find($id);

        if ((auth('admin')->check() ) || (auth()->id() == $invoice?->user_id))
        {

            $qrCode = Storage::url('public/invoices/qrcodes/' . 'invoice-'.$invoice?->id.'.png');

            $pdf = PDF::loadView('invoices.price-offer-ar' , compact('invoice','qrCode'));

            $filename = 'price-offer-' . $invoice->id . '-for-order-' . $invoice->order_id . '-' . Carbon::now()->timestamp . '.pdf';

            Storage::disk('public')->put('invoices/' . $filename, $pdf->output());

            $this->clearAllInvoicesExcept($filename);

            return Inertia::location(Storage::disk('public')->url('invoices/' . $filename));
        }

        return back()->with('error', __('Order not Found'));
    }

    public function clearAllInvoicesExcept($filename): void
    {
        $directoryPath = storage_path('app/public/invoices');
        $fileToKeep = $filename;

        $files = File::files($directoryPath);

        foreach ($files as $file) {
            $filename = pathinfo($file, PATHINFO_BASENAME);

            if ($filename !== $fileToKeep && File::exists($file) && $this->isFileOlderThan($file, 5)) {
                File::delete($file);
            }
        }
    }

    /**
     * Check if a file is older than a specified number of hours.
     *
     * @param string $filePath
     * @param int $hours
     * @return bool
     */
    private function isFileOlderThan($filePath, $hours): bool
    {
        $fileCreationTime = File::lastModified($filePath);
        $currentTimestamp = Carbon::now()->timestamp;

        $timeDifference = $currentTimestamp - $fileCreationTime;

        $hoursInSeconds = 10;
        return $timeDifference > $hoursInSeconds;
    }


}
