<?php
// Public verification of Moodle Open Badge assertions by their unique hash.

require_once(__DIR__ . '/../../config.php');

$code = optional_param('code', '', PARAM_ALPHANUM);
$PAGE->set_url(new moodle_url('/theme/minerva/validate.php', $code ? ['code' => $code] : []));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->add_body_class('minerva-badge-validation-page');
$PAGE->set_title(get_string('validationtitle', 'theme_minerva'));
$PAGE->set_heading(get_string('validationtitle', 'theme_minerva'));

$issued = false;
if ($code !== '' && !empty($CFG->enablebadges)) {
    $hashcomparison = $DB->sql_compare_text('bi.uniquehash', 255);
    $issued = $DB->get_record_sql(
        "SELECT bi.id, bi.dateissued, b.name
           FROM {badge_issued} bi
           JOIN {badge} b ON b.id = bi.badgeid
          WHERE {$hashcomparison} = ?",
        [$code], IGNORE_MISSING
    );
}

echo $OUTPUT->header();
echo html_writer::start_div('minerva-certificate-grid');
echo html_writer::start_tag('section', ['class' => 'minerva-certificate-panel minerva-validation-form-panel']);
echo html_writer::start_div('minerva-certificate-panel-head');
echo html_writer::start_div();
echo html_writer::tag('h2', get_string('validationtitle', 'theme_minerva'));
echo html_writer::tag('p', get_string('validationhint', 'theme_minerva'));
echo html_writer::end_div();
echo html_writer::end_div();
echo html_writer::start_tag('form', ['method' => 'get', 'action' => new moodle_url('/theme/minerva/validate.php')]);
echo html_writer::tag('label', get_string('validationcode', 'theme_minerva'), ['for' => 'minerva-badge-code']);
echo html_writer::start_div('minerva-validation-form-row');
echo html_writer::empty_tag('input', [
    'type' => 'text',
    'id' => 'minerva-badge-code',
    'name' => 'code',
    'value' => $code,
    'maxlength' => 255,
    'class' => 'form-control',
    'autocomplete' => 'off',
    'placeholder' => get_string('validationcode', 'theme_minerva'),
    'required' => 'required',
]);
echo html_writer::tag('button', get_string('validationaction', 'theme_minerva'),
    ['type' => 'submit', 'class' => 'btn btn-primary']);
echo html_writer::end_div();
echo html_writer::end_tag('form');
echo html_writer::div(get_string('badgepdfnote', 'theme_minerva'), 'minerva-validation-note');
echo html_writer::end_tag('section');

echo html_writer::start_tag('section', ['class' => 'minerva-certificate-panel minerva-validation-status-panel',
    'aria-live' => 'polite']);
echo html_writer::tag('h2', get_string('validationresult', 'theme_minerva'));
if ($code !== '') {
    if ($issued) {
        echo html_writer::start_div('minerva-validation-result minerva-validation-result--valid');
        echo html_writer::div(html_writer::span('', 'minerva-icon minerva-icon--check'),
            'minerva-validation-symbol', ['aria-hidden' => 'true']);
        echo html_writer::tag('strong', get_string('validationvalid', 'theme_minerva'));
        echo html_writer::tag('p', format_string($issued->name));
        echo html_writer::end_div();
        echo html_writer::start_div('minerva-validation-details');
        echo html_writer::tag('span', get_string('validationissued', 'theme_minerva'));
        echo html_writer::tag('strong', userdate($issued->dateissued,
            get_string('strftimedatefullshort', 'langconfig')));
        echo html_writer::tag('span', get_string('validationcode', 'theme_minerva'));
        echo html_writer::tag('code', s($code));
        echo html_writer::end_div();
        echo html_writer::link(new moodle_url('/badges/assertion.php', ['b' => $code]),
            get_string('validationpublic', 'theme_minerva') . ' ↗',
            ['class' => 'btn btn-primary minerva-validation-public', 'target' => '_blank',
                'rel' => 'noopener noreferrer']);
    } else {
        echo html_writer::start_div('minerva-validation-result minerva-validation-result--invalid');
        echo html_writer::div('!', 'minerva-validation-symbol', ['aria-hidden' => 'true']);
        echo html_writer::tag('strong', get_string('validationinvalid', 'theme_minerva'));
        echo html_writer::end_div();
    }
} else {
    echo html_writer::start_div('minerva-validation-result minerva-validation-result--ready');
    echo html_writer::div(html_writer::span('', 'minerva-icon minerva-icon--award'),
        'minerva-validation-symbol', ['aria-hidden' => 'true']);
    echo html_writer::tag('strong', get_string('validationready', 'theme_minerva'));
    echo html_writer::tag('p', get_string('validationreadyhelp', 'theme_minerva'));
    echo html_writer::end_div();
}
echo html_writer::end_tag('section');
echo html_writer::end_div();
echo $OUTPUT->footer();
