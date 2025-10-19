<?php

namespace App\Actions\Front\Order\Invoices;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Lorisleiva\Actions\Concerns\AsAction;
use PDF;

class ExportPurchaseInvoiceAction
{
    use AsAction;

    public function handle($id)
    {
        #TODO CHANGE THIS DOWNLOAD PURCHASE INVOICE NOT THE PRICING OFFER

        $invoice = Invoice::query()->where([
            'type'=> Invoice::INVOICE,
        ])->find($id);

        if ((auth('admin')->check()) || (auth()->id() == $invoice->user_id))
        {
            $qrCode = Storage::url('public/invoices/qrcodes/' . 'invoice-'.$invoice?->id.'.png');

           $lastShipment =  $invoice->order?->shipments()->latest()->first();

            $pdf = PDF::loadView('invoices.invoice'.'-ar', compact('invoice','qrCode', 'lastShipment'));

            $filename = strtolower(env('APP_NAME')).'-purchase-invoice-' . $invoice->id.'-order-'.$invoice->order_id.'-'.Carbon::now()->timestamp . '.pdf';

            Storage::disk('public')->put('invoices/'.$filename, $pdf->output());

            $this->clearAllInvoicesExcept($filename);

            return Inertia::location(Storage::disk('public')->url('invoices/'.$filename));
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

        $hoursInSeconds = $hours * 3600;
        return $timeDifference > $hoursInSeconds;
    }


}
