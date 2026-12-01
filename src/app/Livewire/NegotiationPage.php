<?php

namespace App\Livewire;

use App\Models\Negotiation;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class NegotiationTrackingPage extends Component
{
    #[Url(except: '')]
    public string $tracking_code = '';

    public string $phone = '';

    #[Locked]
    public ?int $negotiationId = null;

    public function updated(
        string $property,
        mixed $value = null
    ): void {
        if (in_array($property, ['tracking_code', 'phone'], true)) {
            $this->negotiationId = null;
            $this->resetErrorBag('lookup');
        }
    }

    public function lookup(): void
    {
        $validated = $this->validate([
            'tracking_code' => 'required|string|max:50',
            'phone' => 'required|string|max:30',
        ], [
            'tracking_code.required' => 'Kode negosiasi wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $this->resetErrorBag('lookup');
        $this->negotiationId = null;

        $code = strtoupper(trim($validated['tracking_code']));

        $negotiation = Negotiation::query()
            ->where('tracking_code', $code)
            ->first();

        if (
            ! $negotiation ||
            $this->normalizePhone($negotiation->phone)
                !== $this->normalizePhone($validated['phone'])
        ) {
            $this->addError(
                'lookup',
                'Kode negosiasi atau nomor WhatsApp tidak sesuai.'
            );

            return;
        }

        $this->negotiationId = (int) $negotiation->id;
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function render()
    {
        $negotiation = $this->negotiationId
            ? Negotiation::with('car')->find($this->negotiationId)
            : null;

        return view('livewire.negotiation-tracking-page', [
            'negotiation' => $negotiation,
        ]);
    }
}