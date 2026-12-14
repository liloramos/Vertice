import type { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg viewBox="0 0 64 64" aria-hidden="true" {...props}>
            <path d="M5 9l27 48L59 9H44L32 32 20 9z" />
        </svg>
    );
}
