<?php
/**
 * WP-CLI: wp da-core migrate validate | plan | import [--apply].
 *
 * Defaults match the bench, where docker-compose.yml mounts migration/
 * and static/ read-only under /repo.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Payload from --payload, valid, or exit with the errors.
 *
 * @param array $assoc Associative arguments.
 * @return array
 */
function da_core_migrate_cli_payload( array $assoc ): array {
	$payload = da_core_migrate_load( (string) ( $assoc['payload'] ?? '/repo/migration/payload.json' ) );
	if ( is_wp_error( $payload ) ) {
		WP_CLI::error( $payload->get_error_message() );
	}
	$errors = da_core_migrate_validate( $payload );
	if ( $errors ) {
		foreach ( $errors as $error ) {
			WP_CLI::warning( $error );
		}
		WP_CLI::error( sprintf( '%d problemas en el payload.', count( $errors ) ) );
	}
	return $payload;
}

/**
 * Check the payload without touching the site.
 *
 * ## OPTIONS
 *
 * [--payload=<file>]
 * : Payload file. Default: /repo/migration/payload.json
 *
 * @param array $args  Positional arguments.
 * @param array $assoc Associative arguments.
 */
function da_core_migrate_cli_validate( array $args, array $assoc ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundBeforeLastUsed -- WP-CLI signature.
	$payload = da_core_migrate_cli_payload( $assoc );
	WP_CLI::success( sprintf( '%d objetos y %d términos válidos.', count( $payload['items'] ), count( (array) ( $payload['terms'] ?? array() ) ) ) );
}

/**
 * Show what import would create, skip or refuse.
 *
 * ## OPTIONS
 *
 * [--payload=<file>]
 * : Payload file. Default: /repo/migration/payload.json
 *
 * [--format=<format>]
 * : table, csv, json or yaml. Default: table
 *
 * @param array $args  Positional arguments.
 * @param array $assoc Associative arguments.
 */
function da_core_migrate_cli_plan( array $args, array $assoc ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundBeforeLastUsed -- WP-CLI signature.
	$rows = da_core_migrate_plan( da_core_migrate_cli_payload( $assoc ) );
	foreach ( $rows as &$row ) {
		$row['changed'] = $row['changed'] ? 'sí' : '';
	}
	unset( $row );
	WP_CLI\Utils\format_items( (string) ( $assoc['format'] ?? 'table' ), $rows, array( 'key', 'action', 'id', 'changed' ) );
}

/**
 * Import the payload. A dry run unless --apply is given.
 *
 * ## OPTIONS
 *
 * [--payload=<file>]
 * : Payload file. Default: /repo/migration/payload.json
 *
 * [--static=<dir>]
 * : Folder the media paths are relative to. Default: /repo/static
 *
 * [--apply]
 * : Create the missing objects. Existing keys are skipped.
 *
 * @param array $args  Positional arguments.
 * @param array $assoc Associative arguments.
 */
function da_core_migrate_cli_import( array $args, array $assoc ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundBeforeLastUsed -- WP-CLI signature.
	$payload = da_core_migrate_cli_payload( $assoc );
	$apply   = (bool) WP_CLI\Utils\get_flag_value( $assoc, 'apply', false );
	$report  = da_core_migrate_import( $payload, (string) ( $assoc['static'] ?? '/repo/static' ), $apply );
	foreach ( $report['warnings'] as $warning ) {
		WP_CLI::warning( $warning );
	}
	foreach ( $report['conflict'] as $key ) {
		WP_CLI::warning( $key . ': el slug ya existe sin clave de origen; no se toca.' );
	}
	foreach ( $report['changed'] as $key ) {
		WP_CLI::log( $key . ': la fuente cambió desde la importación; no se actualiza.' );
	}
	$summary = sprintf(
		$report['dry_run'] ? '%d por crear, %d existentes, %d en conflicto.' : '%d creados, %d existentes, %d en conflicto.',
		count( $report['create'] ),
		count( $report['skip'] ),
		count( $report['conflict'] )
	);
	if ( $report['dry_run'] ) {
		WP_CLI::log( 'Simulación: no se escribió nada. ' . $summary . ' Use --apply para importar.' );
		return;
	}
	WP_CLI::success( $summary . sprintf( ' %d medios copiados.', $report['media'] ) );
}

WP_CLI::add_command( 'da-core migrate validate', 'da_core_migrate_cli_validate' );
WP_CLI::add_command( 'da-core migrate plan', 'da_core_migrate_cli_plan' );
WP_CLI::add_command( 'da-core migrate import', 'da_core_migrate_cli_import' );
