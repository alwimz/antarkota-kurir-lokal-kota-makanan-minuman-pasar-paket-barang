import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../core/image_picker_service.dart';
import '../../widgets/antarkota_widgets.dart';

Future<void> showTopupSheet(
  BuildContext context, {
  required AppDependencies deps,
  required VoidCallback onSuccess,
}) {
  final amountCtrl = TextEditingController(text: '50000');
  final bankCtrl = TextEditingController();
  PickedImageFile? proof;
  bool submitting = false;
  String? err;

  return showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: Colors.white,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
    ),
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setSheet) => Padding(
        padding: EdgeInsets.fromLTRB(
          20,
          16,
          20,
          MediaQuery.of(ctx).viewInsets.bottom + 20,
        ),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Text(
                'Ajukan Top-Up Saldo Deposit',
                style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800),
              ),
              const SizedBox(height: 6),
              const Text(
                'Transfer ke Rekening Kota Malang (BCA 1234567890 a/n PT AntarKota Lokal) lalu unggah bukti transfer.',
                style: TextStyle(fontSize: 12, color: AppColors.inkSecondary),
              ),
              if (err != null) ...[
                const SizedBox(height: 10),
                ErrorBanner(message: err!),
              ],
              const SizedBox(height: 12),
              TextField(
                controller: amountCtrl,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(
                  hintText: 'Minimal Rp 20.000',
                  labelText: 'Nominal Top-Up (Rp)',
                ),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: bankCtrl,
                decoration: const InputDecoration(
                  hintText: 'Contoh: BRI - Budi Santoso',
                  labelText: 'Bank & Nama Pengirim',
                ),
              ),
              const SizedBox(height: 12),
              if (proof != null)
                Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: ClipRRect(
                    borderRadius: BorderRadius.circular(14),
                    child: Image.memory(
                      proof!.bytes,
                      height: 120,
                      fit: BoxFit.cover,
                    ),
                  ),
                ),
              OutlinedButton.icon(
                onPressed: () async {
                  final img = await ImagePickerService.pickImage();
                  if (img != null) setSheet(() => proof = img);
                },
                icon: const Icon(LucideIcons.upload, size: 17),
                label: Text(
                  proof != null
                      ? 'Ganti Bukti Transfer'
                      : 'Pilih Foto Bukti Transfer',
                ),
              ),
              const SizedBox(height: 14),
              SizedBox(
                height: 50,
                child: ElevatedButton(
                  onPressed: submitting
                      ? null
                      : () async {
                          final amount =
                              int.tryParse(amountCtrl.text.trim()) ?? 0;
                          if (amount < 20000) {
                            setSheet(() => err = 'Minimal Top-Up Rp 20.000.');
                            return;
                          }
                          if (bankCtrl.text.trim().length < 3) {
                            setSheet(
                              () => err = 'Nama bank pengirim wajib diisi.',
                            );
                            return;
                          }
                          if (proof == null) {
                            setSheet(() => err = 'Unggah foto bukti transfer.');
                            return;
                          }
                          setSheet(() {
                            submitting = true;
                            err = null;
                          });
                          try {
                            await deps.courier.submitTopup(
                              amountIdr: amount,
                              bankSender: bankCtrl.text,
                              proofImage: proof!,
                            );
                            if (!ctx.mounted) return;
                            Navigator.of(ctx).pop();
                            onSuccess();
                          } on ApiException catch (e) {
                            setSheet(() {
                              submitting = false;
                              err = e.message;
                            });
                          } catch (e) {
                            setSheet(() {
                              submitting = false;
                              err = 'Gagal mengajukan Top-Up: $e';
                            });
                          }
                        },
                  child: submitting
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text('Kirim Pengajuan Top-Up'),
                ),
              ),
            ],
          ),
        ),
      ),
    ),
  );
}

Future<void> showWithdrawSheet(
  BuildContext context, {
  required AppDependencies deps,
  required int availableBalance,
  required VoidCallback onSuccess,
}) {
  final amountCtrl = TextEditingController(text: '25000');
  final bankCtrl = TextEditingController();
  final accNoCtrl = TextEditingController();
  final holderCtrl = TextEditingController();
  bool submitting = false;
  String? err;

  return showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: Colors.white,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
    ),
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setSheet) => Padding(
        padding: EdgeInsets.fromLTRB(
          20,
          16,
          20,
          MediaQuery.of(ctx).viewInsets.bottom + 20,
        ),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Text(
                'Ajukan Penarikan Saldo (Withdraw)',
                style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800),
              ),
              const SizedBox(height: 6),
              Text(
                'Saldo tersedia: ${AppFormat.rupiah(availableBalance)}',
                style: const TextStyle(
                  fontSize: 12.5,
                  fontWeight: FontWeight.w700,
                  color: AppColors.primary,
                ).merge(AppFormat.tabular),
              ),
              if (err != null) ...[
                const SizedBox(height: 10),
                ErrorBanner(message: err!),
              ],
              const SizedBox(height: 12),
              TextField(
                controller: amountCtrl,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(
                  hintText: 'Minimal Rp 25.000',
                  labelText: 'Nominal Penarikan (Rp)',
                ),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: bankCtrl,
                decoration: const InputDecoration(
                  hintText: 'BCA / BRI / Mandiri / Dana / GoPay',
                  labelText: 'Bank / E-Wallet Tujuan',
                ),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: accNoCtrl,
                decoration: const InputDecoration(
                  hintText: 'Nomor rekening / e-wallet',
                  labelText: 'Nomor Rekening',
                ),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: holderCtrl,
                decoration: const InputDecoration(
                  hintText: 'Nama pemilik rekening',
                  labelText: 'Atas Nama',
                ),
              ),
              const SizedBox(height: 14),
              SizedBox(
                height: 50,
                child: ElevatedButton(
                  onPressed: submitting
                      ? null
                      : () async {
                          final amount =
                              int.tryParse(amountCtrl.text.trim()) ?? 0;
                          if (amount < 25000) {
                            setSheet(() => err = 'Minimal penarikan Rp 25.000.');
                            return;
                          }
                          setSheet(() {
                            submitting = true;
                            err = null;
                          });
                          try {
                            await deps.courier.submitWithdraw(
                              amountIdr: amount,
                              bankName: bankCtrl.text,
                              accountNumber: accNoCtrl.text,
                              accountHolder: holderCtrl.text,
                            );
                            if (!ctx.mounted) return;
                            Navigator.of(ctx).pop();
                            onSuccess();
                          } on ApiException catch (e) {
                            setSheet(() {
                              submitting = false;
                              err = e.message;
                            });
                          } catch (e) {
                            setSheet(() {
                              submitting = false;
                              err = 'Gagal mengajukan Withdraw: $e';
                            });
                          }
                        },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.secondaryDeep,
                  ),
                  child: submitting
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text('Ajukan Pencairan'),
                ),
              ),
            ],
          ),
        ),
      ),
    ),
  );
}
