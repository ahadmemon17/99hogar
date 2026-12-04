<?php

namespace App\Services;

use App\Models\PropertyDetailsHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PropertyDetailsHistoryService
{
    private const GUEST_TOKEN_SESSION_KEY = 'property_details_history_guest_token';

    public function recordVisit(Request $request, int $propertyId): void
    {
        $user = $request->user();

        if ($user) {
            $this->claimGuestHistory($request, $user->getAuthIdentifier());
            $historyUserId = (string) $user->getAuthIdentifier();
        } else {
            $token = $request->session()->get(self::GUEST_TOKEN_SESSION_KEY);

            if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
                $token = bin2hex(random_bytes(32));
                $request->session()->put(self::GUEST_TOKEN_SESSION_KEY, $token);
            }

            $historyUserId = hash('sha256', $token);
        }

        PropertyDetailsHistory::create([
            'user_id' => $historyUserId,
            'proparty_id' => $propertyId,
        ]);
    }

    public function claimGuestHistory(Request $request, int|string $userId): void
    {
        $token = $request->session()->get(self::GUEST_TOKEN_SESSION_KEY);

        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            $request->session()->forget(self::GUEST_TOKEN_SESSION_KEY);
            return;
        }

        $tokenUserId = hash('sha256', $token);

        DB::transaction(function () use ($tokenUserId, $userId) {
            PropertyDetailsHistory::where('user_id', $tokenUserId)
                ->lockForUpdate()
                ->update([
                    'user_id' => (string) $userId,
                    'updated_at' => now(),
                ]);
        });

        $request->session()->forget(self::GUEST_TOKEN_SESSION_KEY);
    }
}
