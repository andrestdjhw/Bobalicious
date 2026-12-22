<?php
/**
 * Horario por temporada (BRIEF 1 y 4.8). Una sola fuente: bobalicious_config('hours').
 * Lo usan la barra superior, el footer, el Home, Visit, el chatbot y el schema.
 */

const BOBALICIOUS_DAYS = array('mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday');

function bobalicious_now() {
  return new DateTimeImmutable('now', new DateTimeZone(bobalicious_config('timezone')));
}

function bobalicious_has_hours() {
  return !empty(bobalicious_config('hours'));
}

/** Temporada vigente para una fecha (por mes). */
function bobalicious_season($date = null) {
  $month = (int) ($date ?: bobalicious_now())->format('n');
  foreach (bobalicious_config('hours') as $season) {
    if (in_array($month, $season['months'], true)) {
      return $season;
    }
  }
  return null;
}

/** "11:00" → "11am", "21:30" → "9:30pm" */
function bobalicious_format_time($time) {
  [$h, $m] = array_map('intval', explode(':', $time));
  $suffix  = $h >= 12 && $h < 24 ? 'pm' : 'am';
  $h12     = $h % 12 ?: 12;
  return $h12 . ($m ? ':' . str_pad($m, 2, '0', STR_PAD_LEFT) : '') . $suffix;
}

function bobalicious_format_range($range) {
  return $range ? bobalicious_format_time($range[0]) . ' – ' . bobalicious_format_time($range[1]) : 'Closed';
}

/** Horario de hoy como texto ("11am – 9pm" / "Closed"), o '' si no hay horario confirmado. */
function bobalicious_today_hours_label() {
  $season = bobalicious_season();
  if (!$season) {
    return '';
  }
  $day = strtolower(bobalicious_now()->format('D'));
  return bobalicious_format_range($season['days'][$day] ?? null);
}

/** openingHoursSpecification de la temporada vigente para el schema. */
function bobalicious_opening_hours_schema() {
  $season = bobalicious_season();
  if (!$season) {
    return array();
  }
  $spec = array();
  foreach (BOBALICIOUS_DAYS as $key => $name) {
    if (!empty($season['days'][$key])) {
      $spec[] = array(
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => 'https://schema.org/' . $name,
        'opens'     => $season['days'][$key][0],
        'closes'    => $season['days'][$key][1],
      );
    }
  }
  return $spec;
}
