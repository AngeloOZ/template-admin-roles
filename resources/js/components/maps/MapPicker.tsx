import { Map, Marker } from '@vis.gl/react-google-maps';

type LatLng = { lat: number; lng: number };

type MapPickerProps = {
    value: LatLng;
    onChange?: (next: LatLng) => void;
    zoom?: number;
    height?: number | string;
    className?: string;

    disableUI?: boolean;
    greedy?: boolean;

    draggable?: boolean;
};

export default function MapPicker({
    value,
    onChange,
    zoom = 15,
    height = 320,
    className = '',
    disableUI = true,
    greedy = true,
    draggable,
}: MapPickerProps) {
    const center = value;
    const isEditable = typeof onChange === 'function';
    const canDrag = draggable ?? isEditable;

    return (
        <div className={`w-full overflow-hidden rounded-2xl border bg-background ${className}`} style={{ height }}>
            <Map
                defaultCenter={center}
                defaultZoom={zoom}
                gestureHandling={greedy ? 'greedy' : 'cooperative'}
                disableDefaultUI={disableUI}
                clickableIcons={false}
                onClick={(e) => {
                    if (!isEditable) return;
                    const latLng = e.detail.latLng;
                    if (!latLng) return;
                    onChange?.({ lat: latLng.lat, lng: latLng.lng });
                }}
            >
                <Marker
                    position={center}
                    draggable={canDrag}
                    onDragEnd={(e) => {
                        if (!isEditable) return;
                        onChange?.({ lat: e.latLng.lat(), lng: e.latLng.lng() });
                    }}
                />
            </Map>
        </div>
    );
}
