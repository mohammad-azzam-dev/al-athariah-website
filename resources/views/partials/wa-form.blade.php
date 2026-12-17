{{--
    A form whose submit opens WhatsApp with the filled-in data (public/js/register.js).
    Params: $id (unique prefix), $intro (first line of the WhatsApp message), $levelLabel,
    $messageLabel, $messageKey (label used for the message in WhatsApp), $levels.
--}}
<form class="wa-form" id="{{ $id }}Form" novalidate data-wa="{{ \App\Support\WhatsApp::number() }}" data-intro="{{ $intro }}">
    <div class="field">
        <label for="{{ $id }}Name">الاسم</label>
        <input id="{{ $id }}Name" name="name" type="text" autocomplete="name" required aria-describedby="{{ $id }}NameErr"
               data-key="الاسم" data-min="2" data-err="فضلًا اكتب اسمك.">
        <p class="field__err" id="{{ $id }}NameErr" role="alert"></p>
    </div>
    <div class="field">
        <label for="{{ $id }}Level">{{ $levelLabel }}</label>
        <select id="{{ $id }}Level" name="level" required aria-describedby="{{ $id }}LevelErr"
                data-key="المستوى" data-min="1" data-err="فضلًا اختر المستوى.">
            <option value="">اختر المستوى</option>
            @foreach ($levels as $opt)<option>{{ $opt }}</option>@endforeach
        </select>
        <p class="field__err" id="{{ $id }}LevelErr" role="alert"></p>
    </div>
    <div class="field">
        <label for="{{ $id }}Msg">{{ $messageLabel }}</label>
        <textarea id="{{ $id }}Msg" name="message" rows="5" required aria-describedby="{{ $id }}MsgErr"
                  data-key="{{ $messageKey }}" data-min="5" data-err="فضلًا اكتب {{ $messageLabel }} (٥ أحرف على الأقل)."></textarea>
        <p class="field__err" id="{{ $id }}MsgErr" role="alert"></p>
    </div>
    <button class="btn btn--primary btn--wa-icon" type="submit">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.6.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .2-1.2c-.1-.1-.3-.2-.5-.3z"/></svg>
        إرسال عبر واتساب
    </button>
</form>
