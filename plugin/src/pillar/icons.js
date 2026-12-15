/**
 * Pillar emblems for the editor. Keep in step with iws_blocks_pillar_icon()
 * in plugin/inc/pillars.php, which renders them on the site.
 */
const PATHS = {
	make: (
		<>
			<path d="M6 36h36" />
			<rect x="9" y="24" width="7" height="12" />
			<rect x="20.5" y="17" width="7" height="19" />
			<rect x="32" y="9" width="7" height="27" />
			<path d="M8 18l10-8 7 5 13-10" />
			<path d="M33 5h5v5" />
		</>
	),
	keep: (
		<>
			<path d="M24 5l15 6v11c0 10-6.5 17-15 21C15.5 39 9 32 9 22V11z" />
			<rect x="17" y="21" width="14" height="10" rx="1" />
			<path d="M20 21v-3a4 4 0 0 1 8 0v3" />
		</>
	),
	invest: (
		<>
			<path d="M24 42V22" />
			<path d="M24 26c0-7-5-11-13-11 0 7 5 11 13 11z" />
			<path d="M24 22c0-8 5-13 14-13 0 8-5 13-14 13z" />
			<path d="M14 42h20" />
		</>
	),
	team: (
		<>
			<ellipse cx="24" cy="26" rx="14" ry="7" />
			<circle cx="24" cy="10" r="3.5" />
			<circle cx="8" cy="16" r="3.5" />
			<circle cx="40" cy="16" r="3.5" />
			<circle cx="8" cy="38" r="3.5" />
			<circle cx="40" cy="38" r="3.5" />
			<circle cx="24" cy="42" r="3.5" />
		</>
	),
};

export const ICON_KEYS = Object.keys( PATHS );

export default function PillarIcon( { name, size = 48 } ) {
	return (
		<svg
			className="iws-pillar-icon"
			aria-hidden="true"
			focusable="false"
			width={ size }
			height={ size }
			viewBox="0 0 48 48"
			fill="none"
			stroke="currentColor"
			strokeWidth="2.2"
			strokeLinecap="round"
			strokeLinejoin="round"
		>
			{ PATHS[ name ] || PATHS.make }
		</svg>
	);
}
