CHAR INSERT EXTENSION

	Version 2.0
	© 2015-? Brooke Vibber
	© 2026 WikiMANNia

This is free software licenced under the GNU General Public Licence. Please
see http://www.gnu.org/copyleft/gpl.html for further details, including the
full text and terms of the licence.

== Overview ==

The CharInsert extension allows the creation of JavaScript links that, when clicked,
insert predefined text into a text box.

These links are usually used in `MediaWiki:Edittools` system message.

== Requirements ==

This version of the CharInsert extension requires MediaWiki 1.35.0 or above.

== Installation ==

To install the extension, place all extension files into a `CharInsert`
directory within your MediaWiki `extensions` directory, then edit
`LocalSettings.php` and add the following line

	wfLoadExtension( 'CharInsert' );

Installation can be verified through the Special:Version page on the wiki.

== Change log ==
9 December 2026
Version 2.0.0
	use Compat::init() for compatibility
	use if ( class_exists( \ClassName::class ) for compatibility
	use if ( interface_exists( \InterfaceName::class ) for compatibility
