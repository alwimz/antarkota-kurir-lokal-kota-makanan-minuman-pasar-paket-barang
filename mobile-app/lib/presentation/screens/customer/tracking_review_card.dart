import 'package:flutter/material.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';

class TrackingReviewFormCard extends StatelessWidget {
  const TrackingReviewFormCard({
    super.key,
    required this.selectedRating,
    required this.onRatingChanged,
    required this.commentCtrl,
    required this.loading,
    required this.onSubmit,
  });

  final int selectedRating;
  final ValueChanged<int> onRatingChanged;
  final TextEditingController commentCtrl;
  final bool loading;
  final VoidCallback onSubmit;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.secondarySoft,
        borderRadius: BorderRadius.circular(18),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Beri Rating Pengantaran',
            style: TextStyle(
              fontSize: 14.5,
              fontWeight: FontWeight.w800,
              color: AppColors.inkPrimary,
            ),
          ),
          const SizedBox(height: 8),
          Row(
            children: List.generate(5, (i) {
              final star = i + 1;
              return IconButton(
                onPressed: () => onRatingChanged(star),
                icon: Icon(
                  Icons.star_rounded,
                  size: 32,
                  color: star <= selectedRating
                      ? AppColors.secondary
                      : const Color(0xFFCBD5E1),
                ),
              );
            }),
          ),
          TextField(
            controller: commentCtrl,
            maxLines: 2,
            decoration: const InputDecoration(
              hintText: 'Tulis ulasan pengalaman Anda (opsional)...',
              fillColor: Colors.white,
            ),
          ),
          const SizedBox(height: 10),
          SizedBox(
            width: double.infinity,
            height: 48,
            child: ElevatedButton(
              onPressed: loading ? null : onSubmit,
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.secondaryDeep,
              ),
              child: const Text('Kirim Ulasan'),
            ),
          ),
        ],
      ),
    );
  }
}

class TrackingExistingReviewCard extends StatelessWidget {
  const TrackingExistingReviewCard({super.key, required this.review});

  final OrderReviewModel review;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.mintSoft,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Row(
        children: [
          const Icon(Icons.star_rounded, color: AppColors.secondary, size: 24),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Ulasan Anda: ${review.rating}/5 Bintang',
                  style: const TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                if (review.comment != null && review.comment!.isNotEmpty)
                  Text(
                    review.comment!,
                    style: const TextStyle(
                      fontSize: 12.5,
                      color: AppColors.inkSecondary,
                    ),
                  ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
