<?php
// database/seeders/StationSeeder.php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run()
    {
        $stations = [

            // ── Tagbilaran City ──────────────────────────────────────────
            ['name' => 'Petron Tagbilaran CPG',          'brand' => 'Petron',   'address' => 'CPG Avenue, Tagbilaran City',                       'municipality' => 'Tagbilaran City', 'latitude' => 9.6555,  'longitude' => 123.8522],
            ['name' => 'Petron Tagbilaran Mansasa',       'brand' => 'Petron',   'address' => 'Mansasa Road, Tagbilaran City',                      'municipality' => 'Tagbilaran City', 'latitude' => 9.6610,  'longitude' => 123.8430],
            ['name' => 'Shell Tagbilaran Rizal',          'brand' => 'Shell',    'address' => 'Rizal Street, Tagbilaran City',                      'municipality' => 'Tagbilaran City', 'latitude' => 9.6500,  'longitude' => 123.8500],
            ['name' => 'Shell Tagbilaran CPG',            'brand' => 'Shell',    'address' => 'CPG Avenue, Tagbilaran City',                        'municipality' => 'Tagbilaran City', 'latitude' => 9.6535,  'longitude' => 123.8545],
            ['name' => 'Caltex Tagbilaran Marcos',        'brand' => 'Caltex',   'address' => 'Marcos Avenue, Tagbilaran City',                     'municipality' => 'Tagbilaran City', 'latitude' => 9.6600,  'longitude' => 123.8550],
            ['name' => 'Caltex Tagbilaran Bool',          'brand' => 'Caltex',   'address' => 'Bool District, Tagbilaran City',                     'municipality' => 'Tagbilaran City', 'latitude' => 9.6470,  'longitude' => 123.8560],
            ['name' => 'Seaoil Tagbilaran CPG',           'brand' => 'Seaoil',   'address' => 'CPG Avenue Extension, Tagbilaran City',              'municipality' => 'Tagbilaran City', 'latitude' => 9.6580,  'longitude' => 123.8480],
            ['name' => 'Seaoil Tagbilaran Dao',           'brand' => 'Seaoil',   'address' => 'Dao District, Tagbilaran City',                      'municipality' => 'Tagbilaran City', 'latitude' => 9.6630,  'longitude' => 123.8600],
            ['name' => 'PTT Tagbilaran',                  'brand' => 'PTT',      'address' => 'CPG Avenue, Tagbilaran City',                        'municipality' => 'Tagbilaran City', 'latitude' => 9.6520,  'longitude' => 123.8510],
            ['name' => 'Flying V Tagbilaran',             'brand' => 'Flying V', 'address' => 'Dampas Road, Tagbilaran City',                       'municipality' => 'Tagbilaran City', 'latitude' => 9.6645,  'longitude' => 123.8570],
            ['name' => 'Phoenix Tagbilaran',              'brand' => 'Phoenix',  'address' => 'CPG Avenue, Tagbilaran City',                        'municipality' => 'Tagbilaran City', 'latitude' => 9.6490,  'longitude' => 123.8530],
            ['name' => 'Total Tagbilaran',                'brand' => 'Total',    'address' => 'Gallares Street, Tagbilaran City',                   'municipality' => 'Tagbilaran City', 'latitude' => 9.6508,  'longitude' => 123.8515],

            // ── Panglao ──────────────────────────────────────────────────
            ['name' => 'Petron Panglao',                  'brand' => 'Petron',   'address' => 'Panglao Island Circumferential Road',                'municipality' => 'Panglao',         'latitude' => 9.5800,  'longitude' => 123.7500],
            ['name' => 'Shell Panglao Alona',             'brand' => 'Shell',    'address' => 'Near Alona Beach Road, Panglao',                    'municipality' => 'Panglao',         'latitude' => 9.5500,  'longitude' => 123.7700],
            ['name' => 'GS Gas Station Panglao',          'brand' => 'GS',       'address' => 'Panglao Island Road',                               'municipality' => 'Panglao',         'latitude' => 9.5900,  'longitude' => 123.7600],
            ['name' => 'Caltex Panglao',                  'brand' => 'Caltex',   'address' => 'National Highway, Panglao',                         'municipality' => 'Panglao',         'latitude' => 9.5850,  'longitude' => 123.7550],
            ['name' => 'Seaoil Panglao',                  'brand' => 'Seaoil',   'address' => 'Panglao Circumferential Road',                      'municipality' => 'Panglao',         'latitude' => 9.5750,  'longitude' => 123.7650],

            // ── Dauis ────────────────────────────────────────────────────
            ['name' => 'Total Dauis',                     'brand' => 'Total',    'address' => 'Dauis-Panglao Road, Dauis',                         'municipality' => 'Dauis',           'latitude' => 9.6200,  'longitude' => 123.8000],
            ['name' => 'Petron Dauis',                    'brand' => 'Petron',   'address' => 'Dauis National Highway',                            'municipality' => 'Dauis',           'latitude' => 9.6250,  'longitude' => 123.8050],
            ['name' => 'Shell Dauis',                     'brand' => 'Shell',    'address' => 'Dauis-Tagbilaran Road',                             'municipality' => 'Dauis',           'latitude' => 9.6180,  'longitude' => 123.7980],

            // ── Baclayon ─────────────────────────────────────────────────
            ['name' => 'Caltex Baclayon',                 'brand' => 'Caltex',   'address' => 'National Highway, Baclayon',                        'municipality' => 'Baclayon',        'latitude' => 9.6380,  'longitude' => 123.9100],
            ['name' => 'Petron Baclayon',                 'brand' => 'Petron',   'address' => 'Baclayon Highway',                                  'municipality' => 'Baclayon',        'latitude' => 9.6350,  'longitude' => 123.9050],

            // ── Loboc ────────────────────────────────────────────────────
            ['name' => 'Shell Loboc',                     'brand' => 'Shell',    'address' => 'Loboc National Highway',                            'municipality' => 'Loboc',           'latitude' => 9.6650,  'longitude' => 124.0230],
            ['name' => 'Seaoil Loboc',                    'brand' => 'Seaoil',   'address' => 'Loboc Town Proper',                                 'municipality' => 'Loboc',           'latitude' => 9.6630,  'longitude' => 124.0200],

            // ── Loay ─────────────────────────────────────────────────────
            ['name' => 'Caltex Loay',                     'brand' => 'Caltex',   'address' => 'Loay Interior Road, Loay',                         'municipality' => 'Loay',            'latitude' => 9.6000,  'longitude' => 124.0000],
            ['name' => 'Petron Loay',                     'brand' => 'Petron',   'address' => 'Loay National Highway',                            'municipality' => 'Loay',            'latitude' => 9.5980,  'longitude' => 123.9980],

            // ── Bilar ────────────────────────────────────────────────────
            ['name' => 'Shell Bilar',                     'brand' => 'Shell',    'address' => 'Bilar Town Proper, near Rajah Sikatuna National Park','municipality' => 'Bilar',          'latitude' => 9.6900,  'longitude' => 124.0800],
            ['name' => 'Petron Bilar',                    'brand' => 'Petron',   'address' => 'National Highway, Bilar',                          'municipality' => 'Bilar',           'latitude' => 9.6920,  'longitude' => 124.0820],

            // ── Carmen ───────────────────────────────────────────────────
            ['name' => 'Shell Carmen',                    'brand' => 'Shell',    'address' => 'Carmen-Batuan Road, Carmen',                        'municipality' => 'Carmen',          'latitude' => 9.8200,  'longitude' => 124.1900],
            ['name' => 'Petron Carmen',                   'brand' => 'Petron',   'address' => 'National Highway, Carmen',                          'municipality' => 'Carmen',          'latitude' => 9.8230,  'longitude' => 124.1870],
            ['name' => 'Caltex Carmen',                   'brand' => 'Caltex',   'address' => 'Chocolate Hills Road, Carmen',                      'municipality' => 'Carmen',          'latitude' => 9.8180,  'longitude' => 124.1920],
            ['name' => 'Seaoil Carmen',                   'brand' => 'Seaoil',   'address' => 'Carmen Town Proper',                                'municipality' => 'Carmen',          'latitude' => 9.8160,  'longitude' => 124.1950],

            // ── Sagbayan ─────────────────────────────────────────────────
            ['name' => 'Petron Sagbayan',                 'brand' => 'Petron',   'address' => 'Sagbayan Town Proper',                              'municipality' => 'Sagbayan',        'latitude' => 9.8780,  'longitude' => 124.0520],
            ['name' => 'Shell Sagbayan',                  'brand' => 'Shell',    'address' => 'National Highway, Sagbayan',                        'municipality' => 'Sagbayan',        'latitude' => 9.8800,  'longitude' => 124.0500],

            // ── Clarin ───────────────────────────────────────────────────
            ['name' => 'Caltex Clarin',                   'brand' => 'Caltex',   'address' => 'National Highway, Clarin',                          'municipality' => 'Clarin',          'latitude' => 9.9550,  'longitude' => 124.0050],
            ['name' => 'Petron Clarin',                   'brand' => 'Petron',   'address' => 'Clarin Town Proper',                                'municipality' => 'Clarin',          'latitude' => 9.9580,  'longitude' => 124.0070],

            // ── Loon ─────────────────────────────────────────────────────
            ['name' => 'Shell Loon',                      'brand' => 'Shell',    'address' => 'Loon Town Proper, Loon',                           'municipality' => 'Loon',            'latitude' => 9.7900,  'longitude' => 123.8020],
            ['name' => 'Petron Loon',                     'brand' => 'Petron',   'address' => 'National Highway, Loon',                           'municipality' => 'Loon',            'latitude' => 9.7880,  'longitude' => 123.8000],
            ['name' => 'Caltex Loon',                     'brand' => 'Caltex',   'address' => 'Loon-Calape Road',                                 'municipality' => 'Loon',            'latitude' => 9.7920,  'longitude' => 123.8040],

            // ── Calape ───────────────────────────────────────────────────
            ['name' => 'Petron Calape',                   'brand' => 'Petron',   'address' => 'Calape Town Proper',                                'municipality' => 'Calape',          'latitude' => 9.8780,  'longitude' => 123.8820],
            ['name' => 'Shell Calape',                    'brand' => 'Shell',    'address' => 'National Highway, Calape',                          'municipality' => 'Calape',          'latitude' => 9.8800,  'longitude' => 123.8800],
            ['name' => 'Seaoil Calape',                   'brand' => 'Seaoil',   'address' => 'Calape Municipal Area',                             'municipality' => 'Calape',          'latitude' => 9.8760,  'longitude' => 123.8840],

            // ── Tubigon ──────────────────────────────────────────────────
            ['name' => 'Petron Tubigon',                  'brand' => 'Petron',   'address' => 'Port Area, Tubigon',                                'municipality' => 'Tubigon',         'latitude' => 9.9500,  'longitude' => 123.9600],
            ['name' => 'Shell Tubigon',                   'brand' => 'Shell',    'address' => 'Tubigon National Highway',                          'municipality' => 'Tubigon',         'latitude' => 9.9520,  'longitude' => 123.9620],
            ['name' => 'Caltex Tubigon',                  'brand' => 'Caltex',   'address' => 'Tubigon Town Proper',                               'municipality' => 'Tubigon',         'latitude' => 9.9480,  'longitude' => 123.9580],
            ['name' => 'Flying V Tubigon',                'brand' => 'Flying V', 'address' => 'Near Tubigon Port',                                 'municipality' => 'Tubigon',         'latitude' => 9.9460,  'longitude' => 123.9560],

            // ── Inabanga ─────────────────────────────────────────────────
            ['name' => 'Petron Inabanga',                 'brand' => 'Petron',   'address' => 'National Highway, Inabanga',                        'municipality' => 'Inabanga',        'latitude' => 10.0280, 'longitude' => 124.0680],
            ['name' => 'Shell Inabanga',                  'brand' => 'Shell',    'address' => 'Inabanga Town Proper',                              'municipality' => 'Inabanga',        'latitude' => 10.0300, 'longitude' => 124.0700],
            ['name' => 'Caltex Inabanga',                 'brand' => 'Caltex',   'address' => 'Inabanga-Bohol National Road',                      'municipality' => 'Inabanga',        'latitude' => 10.0260, 'longitude' => 124.0660],

            // ── Buenavista ───────────────────────────────────────────────
            ['name' => 'Petron Buenavista',               'brand' => 'Petron',   'address' => 'National Highway, Buenavista',                      'municipality' => 'Buenavista',      'latitude' => 10.0650, 'longitude' => 124.1580],
            ['name' => 'Shell Buenavista',                'brand' => 'Shell',    'address' => 'Buenavista Town Proper',                            'municipality' => 'Buenavista',      'latitude' => 10.0670, 'longitude' => 124.1600],

            // ── Ubay ─────────────────────────────────────────────────────
            ['name' => 'Petron Ubay',                     'brand' => 'Petron',   'address' => 'Ubay Town Proper',                                  'municipality' => 'Ubay',            'latitude' => 10.0500, 'longitude' => 124.4700],
            ['name' => 'Shell Ubay',                      'brand' => 'Shell',    'address' => 'National Highway, Ubay',                            'municipality' => 'Ubay',            'latitude' => 10.0520, 'longitude' => 124.4720],
            ['name' => 'Caltex Ubay',                     'brand' => 'Caltex',   'address' => 'Ubay Port Road',                                    'municipality' => 'Ubay',            'latitude' => 10.0480, 'longitude' => 124.4680],
            ['name' => 'Seaoil Ubay',                     'brand' => 'Seaoil',   'address' => 'Ubay Municipal Area',                               'municipality' => 'Ubay',            'latitude' => 10.0460, 'longitude' => 124.4660],

            // ── Talibon ──────────────────────────────────────────────────
            ['name' => 'Petron Talibon',                  'brand' => 'Petron',   'address' => 'National Highway, Talibon',                         'municipality' => 'Talibon',         'latitude' => 10.1150, 'longitude' => 124.2800],
            ['name' => 'Shell Talibon',                   'brand' => 'Shell',    'address' => 'Talibon Town Proper',                               'municipality' => 'Talibon',         'latitude' => 10.1170, 'longitude' => 124.2820],
            ['name' => 'Caltex Talibon',                  'brand' => 'Caltex',   'address' => 'Talibon-Ubay Road',                                 'municipality' => 'Talibon',         'latitude' => 10.1130, 'longitude' => 124.2780],
            ['name' => 'Flying V Talibon',                'brand' => 'Flying V', 'address' => 'Talibon Market Area',                               'municipality' => 'Talibon',         'latitude' => 10.1110, 'longitude' => 124.2760],

            // ── Trinidad ─────────────────────────────────────────────────
            ['name' => 'Petron Trinidad',                 'brand' => 'Petron',   'address' => 'National Highway, Trinidad',                        'municipality' => 'Trinidad',        'latitude' => 9.9580,  'longitude' => 124.3600],
            ['name' => 'Shell Trinidad',                  'brand' => 'Shell',    'address' => 'Trinidad Town Proper',                              'municipality' => 'Trinidad',        'latitude' => 9.9600,  'longitude' => 124.3620],

            // ── Sierra Bullones ──────────────────────────────────────────
            ['name' => 'Petron Sierra Bullones',          'brand' => 'Petron',   'address' => 'National Highway, Sierra Bullones',                 'municipality' => 'Sierra Bullones', 'latitude' => 9.8300,  'longitude' => 124.3050],
            ['name' => 'Caltex Sierra Bullones',          'brand' => 'Caltex',   'address' => 'Sierra Bullones Town Proper',                       'municipality' => 'Sierra Bullones', 'latitude' => 9.8280,  'longitude' => 124.3030],

            // ── Jagna ────────────────────────────────────────────────────
            ['name' => 'Petron Jagna',                    'brand' => 'Petron',   'address' => 'Jagna Port Area',                                   'municipality' => 'Jagna',           'latitude' => 9.6540,  'longitude' => 124.3600],
            ['name' => 'Shell Jagna',                     'brand' => 'Shell',    'address' => 'National Highway, Jagna',                           'municipality' => 'Jagna',           'latitude' => 9.6560,  'longitude' => 124.3620],
            ['name' => 'Caltex Jagna',                    'brand' => 'Caltex',   'address' => 'Jagna Town Proper',                                 'municipality' => 'Jagna',           'latitude' => 9.6520,  'longitude' => 124.3580],
            ['name' => 'Seaoil Jagna',                    'brand' => 'Seaoil',   'address' => 'Jagna Circumferential Road',                        'municipality' => 'Jagna',           'latitude' => 9.6500,  'longitude' => 124.3560],

            // ── Garcia Hernandez ─────────────────────────────────────────
            ['name' => 'Petron Garcia Hernandez',         'brand' => 'Petron',   'address' => 'National Highway, Garcia Hernandez',                'municipality' => 'Garcia Hernandez','latitude' => 9.6080,  'longitude' => 124.3100],
            ['name' => 'Shell Garcia Hernandez',          'brand' => 'Shell',    'address' => 'Garcia Hernandez Town Proper',                      'municipality' => 'Garcia Hernandez','latitude' => 9.6100,  'longitude' => 124.3120],

            // ── Duero ────────────────────────────────────────────────────
            ['name' => 'Petron Duero',                    'brand' => 'Petron',   'address' => 'National Highway, Duero',                           'municipality' => 'Duero',           'latitude' => 9.7060,  'longitude' => 124.3820],
            ['name' => 'Caltex Duero',                    'brand' => 'Caltex',   'address' => 'Duero Town Proper',                                 'municipality' => 'Duero',           'latitude' => 9.7080,  'longitude' => 124.3840],

            // ── Guindulman ───────────────────────────────────────────────
            ['name' => 'Petron Guindulman',               'brand' => 'Petron',   'address' => 'National Highway, Guindulman',                      'municipality' => 'Guindulman',      'latitude' => 9.7550,  'longitude' => 124.4800],
            ['name' => 'Shell Guindulman',                'brand' => 'Shell',    'address' => 'Guindulman Town Proper',                            'municipality' => 'Guindulman',      'latitude' => 9.7570,  'longitude' => 124.4820],

            // ── Candijay ─────────────────────────────────────────────────
            ['name' => 'Petron Candijay',                 'brand' => 'Petron',   'address' => 'National Highway, Candijay',                        'municipality' => 'Candijay',        'latitude' => 9.8380,  'longitude' => 124.4950],
            ['name' => 'Caltex Candijay',                 'brand' => 'Caltex',   'address' => 'Candijay Town Proper',                              'municipality' => 'Candijay',        'latitude' => 9.8360,  'longitude' => 124.4930],

            // ── Anda ─────────────────────────────────────────────────────
            ['name' => 'Petron Anda',                     'brand' => 'Petron',   'address' => 'Anda Town Proper',                                  'municipality' => 'Anda',            'latitude' => 9.7600,  'longitude' => 124.5500],
            ['name' => 'Shell Anda',                      'brand' => 'Shell',    'address' => 'National Highway, Anda',                            'municipality' => 'Anda',            'latitude' => 9.7620,  'longitude' => 124.5520],

            // ── Mabini ───────────────────────────────────────────────────
            ['name' => 'Petron Mabini',                   'brand' => 'Petron',   'address' => 'National Highway, Mabini',                          'municipality' => 'Mabini',          'latitude' => 9.7200,  'longitude' => 124.3500],
            ['name' => 'Shell Mabini',                    'brand' => 'Shell',    'address' => 'Mabini Town Proper',                                'municipality' => 'Mabini',          'latitude' => 9.7220,  'longitude' => 124.3520],

            // ── Alburquerque ─────────────────────────────────────────────
            ['name' => 'Caltex Alburquerque',             'brand' => 'Caltex',   'address' => 'National Highway, Alburquerque',                    'municipality' => 'Alburquerque',    'latitude' => 9.6100,  'longitude' => 123.9420],
            ['name' => 'Petron Alburquerque',             'brand' => 'Petron',   'address' => 'Alburquerque Town Proper',                          'municipality' => 'Alburquerque',    'latitude' => 9.6120,  'longitude' => 123.9440],

            // ── Antequera ────────────────────────────────────────────────
            ['name' => 'Petron Antequera',                'brand' => 'Petron',   'address' => 'National Highway, Antequera',                       'municipality' => 'Antequera',       'latitude' => 9.7300,  'longitude' => 123.9200],
            ['name' => 'Shell Antequera',                 'brand' => 'Shell',    'address' => 'Antequera Town Proper',                             'municipality' => 'Antequera',       'latitude' => 9.7320,  'longitude' => 123.9220],

            // ── Balilihan ────────────────────────────────────────────────
            ['name' => 'Caltex Balilihan',                'brand' => 'Caltex',   'address' => 'National Highway, Balilihan',                       'municipality' => 'Balilihan',       'latitude' => 9.7450,  'longitude' => 123.9000],
            ['name' => 'Petron Balilihan',                'brand' => 'Petron',   'address' => 'Balilihan Town Proper',                             'municipality' => 'Balilihan',       'latitude' => 9.7470,  'longitude' => 123.9020],

            // ── Cortes ───────────────────────────────────────────────────
            ['name' => 'Shell Cortes',                    'brand' => 'Shell',    'address' => 'National Highway, Cortes',                          'municipality' => 'Cortes',          'latitude' => 9.6900,  'longitude' => 123.9130],
            ['name' => 'Petron Cortes',                   'brand' => 'Petron',   'address' => 'Cortes Town Proper',                                'municipality' => 'Cortes',          'latitude' => 9.6920,  'longitude' => 123.9150],

            // ── Sikatuna ─────────────────────────────────────────────────
            ['name' => 'Petron Sikatuna',                 'brand' => 'Petron',   'address' => 'National Highway, Sikatuna',                        'municipality' => 'Sikatuna',        'latitude' => 9.7650,  'longitude' => 124.0050],
            ['name' => 'Caltex Sikatuna',                 'brand' => 'Caltex',   'address' => 'Sikatuna Town Proper',                              'municipality' => 'Sikatuna',        'latitude' => 9.7670,  'longitude' => 124.0070],

            // ── Valencia ─────────────────────────────────────────────────
            ['name' => 'Shell Valencia',                  'brand' => 'Shell',    'address' => 'National Highway, Valencia',                        'municipality' => 'Valencia',        'latitude' => 9.7100,  'longitude' => 124.0300],
            ['name' => 'Petron Valencia',                 'brand' => 'Petron',   'address' => 'Valencia Town Proper',                              'municipality' => 'Valencia',        'latitude' => 9.7120,  'longitude' => 124.0320],
            ['name' => 'Seaoil Valencia',                 'brand' => 'Seaoil',   'address' => 'Valencia-Sevilla Road',                             'municipality' => 'Valencia',        'latitude' => 9.7080,  'longitude' => 124.0280],

            // ── Sevilla ──────────────────────────────────────────────────
            ['name' => 'Caltex Sevilla',                  'brand' => 'Caltex',   'address' => 'National Highway, Sevilla',                         'municipality' => 'Sevilla',         'latitude' => 9.7400,  'longitude' => 124.0500],
            ['name' => 'Petron Sevilla',                  'brand' => 'Petron',   'address' => 'Sevilla Town Proper',                               'municipality' => 'Sevilla',         'latitude' => 9.7420,  'longitude' => 124.0520],

            // ── Dimiao ───────────────────────────────────────────────────
            ['name' => 'Petron Dimiao',                   'brand' => 'Petron',   'address' => 'National Highway, Dimiao',                          'municipality' => 'Dimiao',          'latitude' => 9.6350,  'longitude' => 124.1700],
            ['name' => 'Shell Dimiao',                    'brand' => 'Shell',    'address' => 'Dimiao Town Proper',                                'municipality' => 'Dimiao',          'latitude' => 9.6370,  'longitude' => 124.1720],

            // ── Lila ─────────────────────────────────────────────────────
            ['name' => 'Caltex Lila',                     'brand' => 'Caltex',   'address' => 'National Highway, Lila',                            'municipality' => 'Lila',            'latitude' => 9.6580,  'longitude' => 124.2000],
            ['name' => 'Petron Lila',                     'brand' => 'Petron',   'address' => 'Lila Town Proper',                                  'municipality' => 'Lila',            'latitude' => 9.6600,  'longitude' => 124.2020],

            // ── Pilar ────────────────────────────────────────────────────
            ['name' => 'Petron Pilar',                    'brand' => 'Petron',   'address' => 'National Highway, Pilar',                           'municipality' => 'Pilar',           'latitude' => 9.8650,  'longitude' => 124.3450],
            ['name' => 'Shell Pilar',                     'brand' => 'Shell',    'address' => 'Pilar Town Proper',                                 'municipality' => 'Pilar',           'latitude' => 9.8670,  'longitude' => 124.3470],

            // ── San Miguel ───────────────────────────────────────────────
            ['name' => 'Caltex San Miguel',               'brand' => 'Caltex',   'address' => 'National Highway, San Miguel',                      'municipality' => 'San Miguel',      'latitude' => 9.9800,  'longitude' => 124.2500],
            ['name' => 'Petron San Miguel',               'brand' => 'Petron',   'address' => 'San Miguel Town Proper',                            'municipality' => 'San Miguel',      'latitude' => 9.9820,  'longitude' => 124.2520],

            // ── Dagohoy ──────────────────────────────────────────────────
            ['name' => 'Petron Dagohoy',                  'brand' => 'Petron',   'address' => 'National Highway, Dagohoy',                         'municipality' => 'Dagohoy',         'latitude' => 9.9700,  'longitude' => 124.2000],
            ['name' => 'Shell Dagohoy',                   'brand' => 'Shell',    'address' => 'Dagohoy Town Proper',                               'municipality' => 'Dagohoy',         'latitude' => 9.9720,  'longitude' => 124.2020],

            // ── Danao ────────────────────────────────────────────────────
            ['name' => 'Petron Danao',                    'brand' => 'Petron',   'address' => 'National Highway, Danao',                           'municipality' => 'Danao',           'latitude' => 9.9850,  'longitude' => 124.3100],
            ['name' => 'Caltex Danao',                    'brand' => 'Caltex',   'address' => 'Danao Town Proper',                                 'municipality' => 'Danao',           'latitude' => 9.9870,  'longitude' => 124.3120],

            // ── Catigbian ────────────────────────────────────────────────
            ['name' => 'Petron Catigbian',                'brand' => 'Petron',   'address' => 'National Highway, Catigbian',                       'municipality' => 'Catigbian',       'latitude' => 9.8500,  'longitude' => 123.9800],
            ['name' => 'Shell Catigbian',                 'brand' => 'Shell',    'address' => 'Catigbian Town Proper',                             'municipality' => 'Catigbian',       'latitude' => 9.8520,  'longitude' => 123.9820],

            // ── San Isidro ───────────────────────────────────────────────
            ['name' => 'Petron San Isidro',               'brand' => 'Petron',   'address' => 'National Highway, San Isidro',                      'municipality' => 'San Isidro',      'latitude' => 10.0800, 'longitude' => 124.3500],
            ['name' => 'Caltex San Isidro',               'brand' => 'Caltex',   'address' => 'San Isidro Town Proper',                            'municipality' => 'San Isidro',      'latitude' => 10.0820, 'longitude' => 124.3520],

        ];

        foreach ($stations as $station) {
            Station::firstOrCreate(
                ['name' => $station['name'], 'municipality' => $station['municipality']],
                array_merge($station, ['is_active' => true])
            );
        }

        $this->command->info('✓ ' . count($stations) . ' stations seeded across ' . collect($stations)->pluck('municipality')->unique()->count() . ' municipalities.');
    }
}
