<?php
/*
Plugin Name: Cyrillic Permalinks
Plugin URI: http://bossakov.eu/cyrillic-permalinks
Description: Transliterates cyrillic letters in post permalinks to their phonetic equivalent in the latin alphabet.
Version: 2.0.5
Author: Petko Bossakov
Author URI: http://bossakov.eu/
License: GPLv3 or later
*/

/*
Copyright 2007-2025 Petko Bossakov

Licensed under the terms of the GPL version 3 or later, see:
http://www.gnu.org/licenses/gpl.txt

Provided without warranty, inluding any implied warrant of merchantability or fitness for purpose.
*/
require_once( dirname( __FILE__ ) . '/class-cyrslugs.php' );
$cyr_slugs = new CyrSlugs();
