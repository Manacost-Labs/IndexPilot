<?php

declare( strict_types=1 );

namespace IndexPilot\Tests\SearchData;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Ежедневная проверка индексации целиком: короткие запуски, сбои Google, выбор страниц.
 */
final class InspectionRunTest extends TestCase {

	/**
	 * @return iterable<string, array{0: string}>
	 */
	public static function cases(): iterable {
		yield 'процесс остановлен посередине' => array( 'killed' );
		yield 'медленные ответы' => array( 'slow' );
		yield 'отказ Google' => array( 'error' );
		yield 'одна страница без ответа' => array( 'silent' );
		yield 'Google не работает' => array( 'outage' );
		yield 'страницы без ответа не держат очередь' => array( 'stuck' );
		yield 'отдельные сбои не заканчивают день' => array( 'scattered' );
		yield 'закрытые страницы не проверяются' => array( 'closed' );
		yield 'адрес с кодами символов' => array( 'encoded' );
		yield 'причина и совет' => array( 'reason' );
	}

	#[DataProvider( 'cases' )]
	public function test_scheduled_check( string $name ): void {
		exec( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/inspection-run.php' ) . ' ' . escapeshellarg( $name ) . ' 2>&1', $output, $code );

		self::assertSame( array( 0, 'PASS' ), array( $code, implode( "\n", $output ) ) );
	}
}
