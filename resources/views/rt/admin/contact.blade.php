{{--
    Admin contact details tab matching admin.js render() for contact.
    Add method="POST" action="..." and @csrf when connecting backend routes.
    Accepts:
    - $contact (array, optional): phone, facebook, instagram, youtube.
--}}
@php($contact = $contact ?? [])
<div class="panel">
    <div id="records">
        <form id="contactForm">
            @foreach (['phone', 'facebook', 'instagram', 'youtube'] as $field)
                <label>
                    {{ $field }}
                    <input class="field" name="{{ $field }}" value="{{ $contact[$field] ?? '' }}">
                </label>
            @endforeach
            <button class="btn">Save contact details</button>
        </form>
    </div>
</div>
