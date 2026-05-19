<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class PrintController extends Controller
{
    public function cetak($id)
    {
        $penerimaan = Penerimaan::with('detail.barang')->findOrFail($id);

        try {
            // Ganti "POS-80" dengan nama printer thermal kamu nanti
            $connector = new WindowsPrintConnector("EPSON TM-T82X");
            $printer = new Printer($connector);

            // Header struk
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
            $printer->text("TOKO SAYA\n");
            $printer->setTextSize(1, 1);
            $printer->text("Sistem Monitoring Barang Masuk\n");
            $printer->text("================================\n");

            // Info penerimaan
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("No. Nota  : " . $penerimaan->nomor_nota . "\n");
            $printer->text("Tanggal   : " . $penerimaan->tanggal . "\n");
            $printer->text("Supplier  : " . ($penerimaan->supplier ?? '-') . "\n");
            $printer->text("--------------------------------\n");

            // Detail barang
            foreach ($penerimaan->detail as $d) {
                $printer->text($d->barang->nama_barang . "\n");
                $printer->text("  " . $d->qty . " " . $d->barang->satuan . "\n");
            }

            $printer->text("================================\n");
            $printer->text("Terima kasih!\n");
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return back()->with('success', 'Struk berhasil dicetak!');

        } catch (\Exception $e) {
            return back()->with('error', 'Printer tidak terhubung: ' . $e->getMessage());
        }
    }
}