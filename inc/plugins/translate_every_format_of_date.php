<?php 

if(!defined("IN_MYBB")){
    die("Direct initialization of this file is not allowed.<br /><br />Please make sure IN_MYBB is defined.");
}

//All the information about the plugin. These will appear in the plugins list.
function translate_every_format_of_date_info()
{
    return array(
        'name'          => "Translate Every Format of Date",
        'description'	  => "Duplicate and modify the language file to your language and all the date normally in english will be in your language -> inc/languages/yourlanguage/translate_every_format_of_date.lang.php",
        "website"       => "http://www.sacremonde.fr",
        "author"        => "Aethera",
        "version"       => "1.0",
        'compatibility' => '18*',
        'codename' => 'translate_every_format_of_date',
    );
}

$plugins->add_hook("my_date", "translate_every_format_of_date_custom");
function translate_every_format_of_date_custom(&$date) {
    global $lang;

    $lang->load('translate_every_format_of_date');
    // Traductions des jours, mois, etc.
    $replacements = [
        // Jours
        'Monday'    => $lang->day_monday,
        'Tuesday'   => $lang->day_tuesday,
        'Wednesday' => $lang->day_wednesday,
        'Thursday'  => $lang->day_thursday,
        'Friday'    => $lang->day_friday,
        'Saturday'  => $lang->day_saturday,
        'Sunday'    => $lang->day_sunday,

        // Abréviations jours
        'Mon' => $lang->day_abbreviated_monday,
        'Tue' => $lang->day_abbreviated_tuesday,
        'Wed' => $lang->day_abbreviated_wednesday,
        'Thu' => $lang->day_abbreviated_thursday,
        'Fri' => $lang->day_abbreviated_friday,
        'Sat' => $lang->day_abbreviated_saturday,
        'Sun' => $lang->day_abbreviated_sunday,

        // Mois
        'January'   => $lang->month_january,
        'February'  => $lang->month_february,
        'March'     => $lang->month_march,
        'April'     => $lang->month_april,
        'May'       => $lang->month_may,
        'June'      => $lang->month_june,
        'July'      => $lang->month_july,
        'August'    => $lang->month_august,
        'September' => $lang->month_september,
        'October'   => $lang->month_october,
        'November'  => $lang->month_november,
        'December'  => $lang->month_december,

        // Mois abbréviés
        'Jan' => $lang->month_abbreviated_january,
        'Feb' => $lang->month_abbreviated_february,
        'Mar' => $lang->month_abbreviated_march,
        'Apr' => $lang->month_abbreviated_april,
        'Jun' => $lang->month_abbreviated_june,
        'Jul' => $lang->month_abbreviated_july,
        'Aug' => $lang->month_abbreviated_august,
        'Sep' => $lang->month_abbreviated_september,
        'Oct' => $lang->month_abbreviated_october,
        'Nov' => $lang->month_abbreviated_november,
        'Dec' => $lang->month_abbreviated_december,
    ];

    // Remplacer les termes dans la date
    $date = strtr($date, $replacements);
}

function translate_every_format_of_date_install()
{

}

//All the activation processes go here
function translate_every_format_of_date_activate()
{

}

//All deactivation processes go here
function translate_every_format_of_date_deactivate()
{

}