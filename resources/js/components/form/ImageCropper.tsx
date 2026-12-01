import { Check, RotateCw, X, ZoomIn, ZoomOut } from 'lucide-react';
import { useCallback, useState } from 'react';
import Cropper from 'react-easy-crop';

interface Point {
    x: number;
    y: number;
}

interface Area {
    x: number;
    y: number;
    width: number;
    height: number;
}

interface ImageCropperProps {
    image: string;
    onCropComplete: (croppedImageBlob: Blob, croppedImageUrl: string) => void;
    onCancel: () => void;
    aspectRatio?: number;
    minWidth?: number;
    minHeight?: number;
}

const createImage = (url: string): Promise<HTMLImageElement> =>
    new Promise((resolve, reject) => {
        const image = new Image();
        image.addEventListener('load', () => resolve(image));
        image.addEventListener('error', (error) => reject(error));
        image.src = url;
    });

async function getCroppedImg(imageSrc: string, pixelCrop: Area, rotation = 0): Promise<{ blob: Blob; url: string }> {
    const image = await createImage(imageSrc);
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');

    if (!ctx) {
        throw new Error('Failed to get canvas context');
    }

    const maxSize = Math.max(image.width, image.height);
    const safeArea = 2 * ((maxSize / 2) * Math.sqrt(2));

    canvas.width = safeArea;
    canvas.height = safeArea;

    ctx.translate(safeArea / 2, safeArea / 2);
    ctx.rotate((rotation * Math.PI) / 180);
    ctx.translate(-safeArea / 2, -safeArea / 2);

    ctx.drawImage(image, safeArea / 2 - image.width * 0.5, safeArea / 2 - image.height * 0.5);

    const data = ctx.getImageData(0, 0, safeArea, safeArea);

    canvas.width = pixelCrop.width;
    canvas.height = pixelCrop.height;

    ctx.putImageData(data, 0 - safeArea / 2 + image.width * 0.5 - pixelCrop.x, 0 - safeArea / 2 + image.height * 0.5 - pixelCrop.y);

    return new Promise((resolve, reject) => {
        canvas.toBlob(
            (blob) => {
                if (!blob) {
                    reject(new Error('Canvas is empty'));
                    return;
                }
                const url = URL.createObjectURL(blob);
                resolve({ blob, url });
            },
            'image/jpeg',
            0.95,
        );
    });
}

export default function ImageCropper({
    image,
    onCropComplete,
    onCancel,
    aspectRatio = 16 / 9, // Default to 16:9 (800×450 or 680×383)
    minWidth = 800,
    minHeight = 450,
}: ImageCropperProps) {
    const [crop, setCrop] = useState<Point>({ x: 0, y: 0 });
    const [zoom, setZoom] = useState(1);
    const [rotation, setRotation] = useState(0);
    const [croppedAreaPixels, setCroppedAreaPixels] = useState<Area | null>(null);
    const [isProcessing, setIsProcessing] = useState(false);

    const onCropChange = (crop: Point) => {
        setCrop(crop);
    };

    const onZoomChange = (zoom: number) => {
        setZoom(zoom);
    };

    const onCropCompleteCallback = useCallback((croppedArea: Area, croppedAreaPixels: Area) => {
        setCroppedAreaPixels(croppedAreaPixels);
    }, []);

    const handleCropConfirm = async () => {
        if (!croppedAreaPixels) return;

        try {
            setIsProcessing(true);
            const { blob, url } = await getCroppedImg(image, croppedAreaPixels, rotation);

            // Validate dimensions
            const img = await createImage(url);
            if (img.width < minWidth || img.height < minHeight) {
                alert(`Cropped image must be at least ${minWidth}×${minHeight}px. Current: ${img.width}×${img.height}px`);
                setIsProcessing(false);
                return;
            }

            onCropComplete(blob, url);
        } catch (e) {
            console.error('Error cropping image:', e);
            alert('Failed to crop image. Please try again.');
        } finally {
            setIsProcessing(false);
        }
    };

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
            <div className="relative flex h-full max-h-screen w-full max-w-6xl flex-col p-4">
                {/* Header */}
                <div className="mb-4 flex items-center justify-between rounded-t-lg bg-stone-900 px-4 py-3">
                    <h2 className="text-xl font-semibold text-white">Crop Image</h2>
                    <button
                        onClick={onCancel}
                        className="rounded-lg p-2 text-stone-400 transition-colors hover:bg-stone-800 hover:text-white"
                        disabled={isProcessing}
                    >
                        <X className="h-5 w-5" />
                    </button>
                </div>

                {/* Cropper Area */}
                <div className="relative mb-4 flex-1 overflow-hidden rounded-lg bg-stone-950">
                    <Cropper
                        image={image}
                        crop={crop}
                        zoom={zoom}
                        rotation={rotation}
                        aspect={aspectRatio}
                        onCropChange={onCropChange}
                        onZoomChange={onZoomChange}
                        onCropComplete={onCropCompleteCallback}
                        restrictPosition={true}
                        showGrid={true}
                        style={{
                            containerStyle: {
                                backgroundColor: '#020617',
                            },
                            cropAreaStyle: {
                                border: '2px solid #3b82f6',
                                color: 'rgba(59, 130, 246, 0.3)',
                            },
                        }}
                    />
                </div>

                {/* Controls */}
                <div className="space-y-4 rounded-b-lg bg-stone-900 p-4">
                    {/* Zoom Control */}
                    <div className="flex items-center gap-4">
                        <ZoomOut className="h-5 w-5 text-stone-400" />
                        <input
                            type="range"
                            min={1}
                            max={3}
                            step={0.1}
                            value={zoom}
                            onChange={(e) => setZoom(Number(e.target.value))}
                            className="h-2 flex-1 cursor-pointer appearance-none rounded-lg bg-stone-700 accent-stone-900"
                            disabled={isProcessing}
                        />
                        <ZoomIn className="h-5 w-5 text-stone-400" />
                    </div>

                    {/* Rotation Control */}
                    <div className="flex items-center gap-4">
                        <RotateCw className="h-5 w-5 text-stone-400" />
                        <input
                            type="range"
                            min={0}
                            max={360}
                            step={1}
                            value={rotation}
                            onChange={(e) => setRotation(Number(e.target.value))}
                            className="h-2 flex-1 cursor-pointer appearance-none rounded-lg bg-stone-700 accent-stone-900"
                            disabled={isProcessing}
                        />
                        <span className="w-12 text-right text-sm text-stone-400">{rotation}°</span>
                    </div>

                    {/* Info & Actions */}
                    <div className="flex items-center justify-between border-t border-stone-700 pt-2">
                        <div className="text-sm text-stone-400">
                            Required: {minWidth}×{minHeight}px minimum • Aspect ratio: {aspectRatio.toFixed(2)}:1
                        </div>
                        <div className="flex gap-3">
                            <button
                                onClick={onCancel}
                                className="rounded-lg bg-stone-800 px-4 py-2 text-sm font-medium text-stone-300 transition-colors hover:bg-stone-700"
                                disabled={isProcessing}
                            >
                                Cancel
                            </button>
                            <button
                                onClick={handleCropConfirm}
                                disabled={isProcessing}
                                className="flex items-center gap-2 rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-blue-800"
                            >
                                {isProcessing ? (
                                    <>
                                        <div className="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" />
                                        Processing...
                                    </>
                                ) : (
                                    <>
                                        <Check className="h-4 w-4" />
                                        Apply Crop
                                    </>
                                )}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
