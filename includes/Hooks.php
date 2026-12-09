<?php

namespace MediaWiki\Extension\CharInsert;

if ( interface_exists( \MediaWiki\Hook\BeforePageDisplayHook::class )
    && !interface_exists( 'MediaWiki\\Output\\Hook\\BeforePageDisplayHook', false )
) {
    class_alias(
        \MediaWiki\Hook\BeforePageDisplayHook::class,
        'MediaWiki\\Output\\Hook\\BeforePageDisplayHook'
    );
}
if ( interface_exists( \MediaWiki\Hook\ParserFirstCallInitHook::class )
    && !interface_exists( 'MediaWiki\\Parser\\Hook\\ParserFirstCallInitHook', false )
) {
    class_alias(
        \MediaWiki\Hook\ParserFirstCallInitHook::class,
        'MediaWiki\\Parser\\Hook\\ParserFirstCallInitHook'
    );
}
use MediaWiki\Output\Hook\BeforePageDisplayHook;
use MediaWiki\Parser\Hook\ParserFirstCallInitHook;

class Hooks implements
	BeforePageDisplayHook,
	ParserFirstCallInitHook
{
    public static function onRegistration() {
        Compat::init();
    }

	/** @inheritDoc */
	public function onBeforePageDisplay( $out, $skin ): void {
		if ( $out->getTitle()->isSpecial( 'Upload' ) ||
			in_array( $out->getActionName(), [ 'edit', 'submit' ] )
		) {
			$out->addModules( 'ext.charinsert' );
			$out->addModuleStyles( 'ext.charinsert.styles' );
		}
	}

	/** @inheritDoc */
	public function onParserFirstCallInit( $parser ) {
		$parser->setHook( 'charinsert', [ CharInsert::class, 'charInsertHook' ] );
	}
}
