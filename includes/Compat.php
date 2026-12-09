<?php

namespace MediaWiki\Extension\CharInsert;

class Compat {

    public static function init(): void {
        self::aliasCoreClasses();
    }

    private static function aliasCoreClasses(): void {

		if ( class_exists( \Html::class ) && /* < 1.40 */
			!class_exists( 'MediaWiki\\Html\\Html', false ) ) {
			class_alias(
				\Html::class,
				'MediaWiki\\Html\\Html' );
		}
		if ( class_exists( \Parser::class ) && /* < 1.42 */
			!class_exists( 'MediaWiki\\Parser\\Parser', false ) ) {
			class_alias(
				\Parser::class,
				'MediaWiki\\Parser\\Parser'
			);
		}
		if ( class_exists( \Sanitizer::class ) && /* < 1.41 */
			!class_exists( 'MediaWiki\\Parser\\Sanitizer', false ) ) {
			class_alias(
				\Sanitizer::class,
				'MediaWiki\\Parser\\Sanitizer'
			);
		}
    }
}