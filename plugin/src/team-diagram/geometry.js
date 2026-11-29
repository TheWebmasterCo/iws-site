/**
 * Node positions around the hub. Must match iws_blocks_team_angles() in render.php.
 *
 * @param {number} count Number of nodes.
 * @return {number[]} Angles in degrees (0 = right, 90 = down).
 */
export function angles( count ) {
	const step = 360 / count;
	const start = -90 - step / 2;
	return Array.from( { length: count }, ( _, i ) =>
		Math.round( start + step * i )
	);
}

// Same ellipse as the CSS: 40% across, 38% down.
const RX = 40;
const RY = 38;

export function Lines( { count } ) {
	return (
		<svg
			className="iws-team__lines"
			viewBox="0 0 100 100"
			preserveAspectRatio="none"
			aria-hidden="true"
			focusable="false"
		>
			{ angles( count ).map( ( deg ) => {
				const r = ( deg * Math.PI ) / 180;
				return (
					<line
						key={ deg }
						x1="50"
						y1="50"
						x2={ 50 + RX * Math.cos( r ) }
						y2={ 50 + RY * Math.sin( r ) }
						vectorEffect="non-scaling-stroke"
					/>
				);
			} ) }
		</svg>
	);
}
