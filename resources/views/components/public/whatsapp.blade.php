@php
    $whatsappUrl = isset($homepageContacts)
        ? ($homepageContacts->firstWhere('slug', 'contact-whatsapp')?->public_url ?? null)
        : null;
@endphp

<a
    href="{{ $whatsappUrl ?? 'https://wa.me/6285336199693?text=Halo%20Verkoop,%20saya%20ingin%20bertanya.' }}"
    class="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Hubungi Verkoop melalui WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>