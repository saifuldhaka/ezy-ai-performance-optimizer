<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Continuous Learning Scheduler
 * Runs weekly scans and applies automated improvements.
 */
class Scheduler {

    private static ?Scheduler $instance = null;

    public static function instance(): Scheduler {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        // Register custom 'weekly' interval if not present
        add_filter( 'cron_schedules', [ $this, 'add_weekly_schedule' ] );

        // Hook the weekly scan action
        add_action( 'ezy_ai_perf_weekly_scan', [ $this, 'run_weekly_improvements' ] );
    }

    public function add_weekly_schedule( array $schedules ): array {
        if ( ! isset( $schedules['weekly'] ) ) {
            $schedules['weekly'] = [
                'interval' => WEEK_IN_SECONDS,
                'display'  => __( 'Once Weekly', 'ezy-ai-performance-optimizer' ),
            ];
        }
        return $schedules;
    }

    public function run_weekly_improvements(): void {
        // 1. Run the full AI scan
        $result = Scanner::instance()->run_full_scan();

        // 2. Auto-apply safe optimizations
        $optimizer = ScriptOptimizer::instance();
        if ( in_array( 'render_blocking_scripts', $result['issues'] ?? [], true ) ) {
            $optimizer->apply( 'defer_scripts' );
        }
        if ( in_array( 'too_many_stylesheets', $result['issues'] ?? [], true ) ) {
            $optimizer->apply( 'preload_critical' );
        }

        // 3. Log improvement run
        $log   = get_option( 'ezy_ai_perf_improvement_log', [] );
        $log[] = [
            'date'    => current_time( 'mysql' ),
            'score'   => $result['score'],
            'applied' => count( $result['issues'] ?? [] ) . ' fixes',
        ];
        // Keep last 52 weeks only
        update_option( 'ezy_ai_perf_improvement_log', array_slice( $log, -52 ) );
    }
}
