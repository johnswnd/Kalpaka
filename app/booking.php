<?php
declare(strict_types=1);

/** Checks a request form. Returns [clean booking row, errors by field]. */
function read_booking(array $in): array
{
    $get = fn(string $k, int $max = 190) => mb_substr(trim(preg_replace('/\s+/u', ' ', is_string($in[$k] ?? null) ? $in[$k] : '')), 0, $max);
    $err = [];
    $kind = $get('kind');
    if (!isset(KINDS[$kind])) {
        $kind = 'contact';
    }
    $name = $get('name', 120);
    $phone = $get('phone', 40);
    $email = $get('email');
    if (mb_strlen($name) < 2) {
        $err['name'] = 'Enter your name.';
    }
    $dig = digits($phone);
    if ($kind === 'contact' && $phone === '' && $email === '') {
        $err['phone'] = 'Enter a phone number or an email so we can reply.';
    } elseif (($kind !== 'contact' || $phone !== '') && (strlen($dig) < 8 || strlen($dig) > 15)) {
        $err['phone'] = 'Enter a phone number we can call, with the country code if it is not Indian.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err['email'] = 'Check the email address.';
    }

    $date = function (string $k, bool $needed, string $what) use ($get, &$err): string {
        $v = $get($k, 10);
        if ($v === '') {
            if ($needed) {
                $err[$k] = "Choose $what.";
            }
            return '';
        }
        $d = DateTime::createFromFormat('!Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) {
            $err[$k] = "Choose $what.";
            return '';
        }
        if ($v < date('Y-m-d')) {
            $err[$k] = 'This date has passed. Choose a later one.';
        }
        return $v;
    };
    $num = function (string $k, int $min, int $max, string $what) use ($in, &$err): int {
        $v = filter_var($in[$k] ?? '', FILTER_VALIDATE_INT);
        if ($v === false || $v < $min || $v > $max) {
            $err[$k] = "Enter $what, from $min to $max.";
            return 0;
        }
        return $v;
    };
    $package = function (string $type) use ($get): ?array {
        return row('SELECT title, slug FROM packages WHERE slug=? AND type=? AND published=1', [$get('package'), $type]);
    };

    $d = [];
    $subject = '';
    $travel = '';
    $guests = null;
    switch ($kind) {
        case 'tour':
            $p = $package('tour');
            $subject = $p['title'] ?? 'Help me choose a package';
            $travel = $date('date', true, 'a travel date');
            $adults = $num('adults', 1, 60, 'the number of adults');
            $children = $num('children', 0, 40, 'the number of children');
            $guests = $adults + $children;
            $d = ['Package' => $subject, 'Travel date' => nice_date($travel), 'Adults' => $adults, 'Children' => $children, 'Starting from' => $get('pickup')];
            break;
        case 'cab':
            $trip = isset(TRIP_TYPES[$get('trip')]) ? $get('trip') : 'oneway';
            $from = $get('pickup');
            $to = $get('drop');
            if ($from === '') {
                $err['pickup'] = 'Enter where we should pick you up.';
            }
            if ($to === '' && $trip !== 'local') {
                $err['drop'] = 'Enter where you are going.';
            }
            $travel = $date('date', true, 'a pickup date');
            $time = $get('time', 5);
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) {
                $err['time'] = 'Choose a pickup time.';
            }
            $back = $trip === 'round' ? $date('return', true, 'a return date') : '';
            if ($back && $travel && $back < $travel) {
                $err['return'] = 'The return date is before the pickup date.';
            }
            $guests = $num('passengers', 1, 100, 'the number of passengers');
            $v = row('SELECT name, seats FROM vehicles WHERE slug=? AND published=1', [$get('vehicle')]);
            $subject = $trip === 'local' ? "Local cab in $from" : "$from to $to";
            $d = ['Trip' => TRIP_TYPES[$trip], 'Pickup' => $from, 'Drop' => $to, 'Pickup date' => nice_date($travel), 'Pickup time' => $time, 'Return date' => nice_date($back), 'Passengers' => $guests, 'Vehicle' => $v['name'] ?? 'Suggest one for us', 'Flight or train number' => $get('flight', 40)];
            break;
        case 'group':
            $p = $package('group');
            $place = $get('place');
            $subject = $p['title'] ?? ($place !== '' ? "Group tour to $place" : '');
            if ($subject === '') {
                $err['place'] = 'Choose a group tour or enter a destination.';
            }
            $travel = $date('date', true, 'a travel date');
            $guests = $num('people', 2, 500, 'the number of people');
            $d = ['Group tour' => $p['title'] ?? '', 'Destination' => $place, 'Travel date' => nice_date($travel), 'People' => $guests, 'Group' => $get('group')];
            break;
        case 'ayurveda':
            $p = $package('ayurveda');
            $subject = $p['title'] ?? 'Help me choose an Ayurveda stay';
            $travel = $date('date', true, 'an arrival date');
            $end = $date('return', false, 'a departure date');
            if ($end && $travel && $end <= $travel) {
                $err['return'] = 'The departure date must be after the arrival date.';
            }
            $guests = $num('guests', 1, 40, 'the number of guests');
            $d = ['Package' => $subject, 'Arrival' => nice_date($travel), 'Departure' => nice_date($end), 'Guests' => $guests];
            break;
        case 'custom':
            $names = array_column(rows('SELECT slug, name FROM destinations WHERE published=1 ORDER BY sort'), 'name', 'slug');
            $places = array_values(array_intersect_key($names, array_flip(array_filter((array) ($in['places'] ?? []), 'is_string'))));
            $travel = $date('date', true, 'a start date');
            $days = $num('days', 1, 60, 'the number of days');
            $guests = $num('guests', 1, 100, 'the number of travellers');
            $subject = 'Custom trip' . ($places ? ': ' . implode(', ', $places) : '');
            $d = ['Places' => implode(', ', $places) ?: 'Suggest places for us', 'Start date' => nice_date($travel), 'Days' => $days, 'Travellers' => $guests];
            break;
        default:
            $subject = $get('about') ?: 'Website message';
    }
    $msg = mb_substr(trim(is_string($in['message'] ?? null) ? str_replace("\r", '', $in['message']) : ''), 0, 3000);
    if ($kind === 'contact' && $msg === '') {
        $err['message'] = 'Write your message.';
    }
    if ($msg !== '') {
        $d[$kind === 'contact' ? 'Message' : 'Requests'] = $msg;
    }
    $d = array_filter($d, fn($v) => $v !== '' && $v !== null);
    return [[
        'kind' => $kind, 'name' => $name, 'phone' => $phone, 'phone_digits' => $dig, 'email' => $email, 'subject' => mb_substr($subject, 0, 250),
        'travel_date' => $travel, 'guests' => $guests, 'details' => json_encode($d, JSON_UNESCAPED_UNICODE),
    ], $err];
}

function save_booking(array $b): array
{
    $abc = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    do {
        $ref = 'KH-';
        for ($i = 0; $i < 6; $i++) {
            $ref .= $abc[random_int(0, strlen($abc) - 1)];
        }
    } while (val('SELECT 1 FROM bookings WHERE ref=?', [$ref]));
    $b += ['ref' => $ref, 'status' => 'new', 'created_at' => now(), 'updated_at' => now()];
    $b['id'] = insert('bookings', $b);

    $text = '';
    foreach (json_decode($b['details'], true) as $k => $v) {
        $text .= "$k: $v\n";
    }
    $to = setting('alert_email', setting('email'));
    if ($to) {
        foreach (preg_split('/[\s,;]+/', $to) as $one) {
            send_mail($one, "New " . strtolower(KINDS[$b['kind']]) . " request: {$b['subject']} ({$b['ref']})",
                "{$b['name']}\nPhone: {$b['phone']}\nEmail: {$b['email']}\n\n$text\nOpen it: " . site_url('admin/bookings/' . $b['id']) . "\n", $b['email']);
        }
    }
    if ($b['email']) {
        send_mail($b['email'], "We have your request ({$b['ref']})", "Thank you for writing to Kalpak Holidays.\n\nYour reference is {$b['ref']}. Our team will contact you to confirm the details and the price. Nothing is booked or charged until you agree.\n\nCheck its status: " . site_url('track') . "\n", setting('email'));
    }
    return $b;
}

function booking_text(array $b): string
{
    return "Hello Kalpak Holidays, I sent a request on your website.\nReference: {$b['ref']}\n{$b['subject']}" . ($b['travel_date'] ? "\nDate: " . nice_date($b['travel_date']) : '') . "\nName: {$b['name']}";
}
