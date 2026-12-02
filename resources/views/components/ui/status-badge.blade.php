@props(['status' => 'active'])

@php
    $map = [
        'active' => 'success', 'enabled' => 'success', 'present' => 'success', 'enrolled' => 'success', 'verified' => 'success',
        'suspended' => 'danger', 'inactive' => 'danger', 'absent' => 'danger', 'disabled' => 'danger', 'rejected' => 'danger',
        'pending' => 'warning', 'late' => 'warning', 'trial' => 'warning', 'expired' => 'warning',
        'draft' => 'secondary', 'archived' => 'secondary', 'ended' => 'secondary',
    ];
    $color = $map[$status] ?? 'primary';
    $label = ucfirst($status);
@endphp

<span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} border border-{{ $color }} border-opacity-25">
    <i class="bi bi-circle-fill me-1" style="font-size: .5rem;"></i>{{ $label }}
</span>