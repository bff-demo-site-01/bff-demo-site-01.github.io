#!/usr/bin/env python3
"""
MSR Tent Mart - WebP Conversion and Image Manifest Generator
Converts eligible JPEGs to WebP, generates responsive downscaled variants for large images,
and produces assets/json/image-manifest.json with exact dimensions and verified variants.
"""

import os
import sys
import json
import datetime
from PIL import Image

REPO_ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
ASSETS_DIR = os.path.join(REPO_ROOT, "assets", "images")
MANIFEST_PATH = os.path.join(REPO_ROOT, "assets", "json", "image-manifest.json")

# Prominent images that get responsive downscaled variants
LARGE_TARGETS = {
    "assets/images/gallery/msr-tent-mart-hero-img-opt.jpg",
    "assets/images/gallery/msr-tent-mart-hero-img.png",
    "assets/images/gallery/msr-tent-mart-white-red-rose-opt.jpg",
    "assets/images/gallery/msr-tent-mart-white-red-rose.jpeg",
    "assets/images/products/sofa/ms-w1-001.jpg",
    "assets/images/products/sofa/sofa-01.jpeg",
    "assets/images/products/flower/mf-pr-001.jpg",
    "assets/images/products/bouquet/mf-bw-017.jpg",
    "assets/images/products/mate/mate-05.jpeg",
    "assets/images/products/screen/ms-w-001.jpg",
    "assets/images/products/mums/mums-group.jpg",
    "assets/images/products/carnation/carnation-group.jpg"
}

def normalize_rel_path(p):
    return os.path.relpath(p, REPO_ROOT).replace("\\", "/")

def generate_responsive_variants(orig_path, im, base_dir, basename):
    variants = []
    w, h = im.size
    rel_orig = normalize_rel_path(orig_path)
    
    # Only downscale where source pixel dimensions allow
    targets = [w_val for w_val in [480, 768] if w_val < w * 0.9]
    
    for tw in targets:
        ratio = tw / w
        th = int(h * ratio)
        var_webp_name = f"{basename}-{tw}w.webp"
        var_jpg_name = f"{basename}-{tw}w.jpg"
        var_webp_path = os.path.join(base_dir, var_webp_name)
        var_jpg_path = os.path.join(base_dir, var_jpg_name)
        
        resized = im.resize((tw, th), Image.Resampling.LANCZOS)
        resized.save(var_webp_path, "WEBP", quality=80, method=6)
        resized.save(var_jpg_path, "JPEG", quality=80, optimize=True)
        
        variants.append({
            "width": tw,
            "height": th,
            "webp": normalize_rel_path(var_webp_path),
            "webpBytes": os.path.getsize(var_webp_path),
            "jpg": normalize_rel_path(var_jpg_path),
            "jpgBytes": os.path.getsize(var_jpg_path)
        })
    return variants

def main():
    print(f"Scanning for images in: {ASSETS_DIR}")
    scanned_files = []
    for root, _, files in os.walk(ASSETS_DIR):
        for f in files:
            ext = os.path.splitext(f)[1].lower()
            if ext in [".jpg", ".jpeg", ".png", ".webp"]:
                scanned_files.append(os.path.join(root, f))

    manifest_entries = {}
    skipped_entries = []
    
    # Process all JPEG images in products and gallery
    for fpath in sorted(scanned_files):
        rel_path = normalize_rel_path(fpath)
        base_dir = os.path.dirname(fpath)
        filename = os.path.basename(fpath)
        basename, ext = os.path.splitext(filename)
        ext_lower = ext.lower()

        # Skip logo/icon PNGs and icons folder
        if "icons" in rel_path or "logo" in filename.lower() or "site.webmanifest" in filename:
            continue
            
        # Skip downscaled responsive files themselves from being treated as primary source
        if basename.endswith("-480w") or basename.endswith("-768w") or basename.endswith("-1200w"):
            continue

        # For primary sources (JPEG and existing hero pairs)
        if ext_lower in [".jpg", ".jpeg"]:
            try:
                with Image.open(fpath) as im:
                    w, h = im.size
                    orig_bytes = os.path.getsize(fpath)
                    
                    target_webp = os.path.join(base_dir, f"{basename}.webp")
                    rel_target_webp = normalize_rel_path(target_webp)
                    
                    # Convert to webp if not already existing
                    webp_existed = os.path.exists(target_webp)
                    if not webp_existed:
                        im.save(target_webp, "WEBP", quality=82, method=6)
                    
                    webp_bytes = os.path.getsize(target_webp) if os.path.exists(target_webp) else 0
                    
                    # Check if WebP is actually beneficial
                    if webp_bytes >= orig_bytes and not webp_existed:
                        os.remove(target_webp)
                        skipped_entries.append({
                            "path": rel_path,
                            "reason": f"webp_larger (orig: {orig_bytes}B, webp: {webp_bytes}B)"
                        })
                        manifest_entries[rel_path] = {
                            "original": rel_path,
                            "format": im.format,
                            "width": w,
                            "height": h,
                            "originalBytes": orig_bytes,
                            "webp": None
                        }
                    else:
                        entry = {
                            "original": rel_path,
                            "format": im.format,
                            "width": w,
                            "height": h,
                            "originalBytes": orig_bytes,
                            "webp": rel_target_webp,
                            "webpBytes": webp_bytes
                        }
                        
                        # If large target, generate responsive candidates
                        if rel_path in LARGE_TARGETS:
                            resp = generate_responsive_variants(fpath, im, base_dir, basename)
                            if resp:
                                entry["responsive"] = resp
                                
                        manifest_entries[rel_path] = entry
            except Exception as e:
                skipped_entries.append({"path": rel_path, "reason": f"error: {str(e)}"})

    # Also handle the hero image png source for responsive 480w candidate
    hero_png = os.path.join(REPO_ROOT, "assets", "images", "gallery", "msr-tent-mart-hero-img.png")
    if os.path.exists(hero_png):
        with Image.open(hero_png) as im:
            # 480w candidate for hero
            h480_webp = os.path.join(REPO_ROOT, "assets", "images", "gallery", "msr-tent-mart-hero-img-480w.webp")
            h480_jpg = os.path.join(REPO_ROOT, "assets", "images", "gallery", "msr-tent-mart-hero-img-480w.jpg")
            if not os.path.exists(h480_webp):
                im_480 = im.resize((480, 480), Image.Resampling.LANCZOS)
                im_480.save(h480_webp, "WEBP", quality=82, method=6)
                im_480.save(h480_jpg, "JPEG", quality=80, optimize=True)

    manifest_data = {
        "meta": {
            "version": "1.0.0",
            "generatedAt": datetime.datetime.now(datetime.timezone.utc).isoformat(),
            "totalImages": len(manifest_entries),
            "skippedCount": len(skipped_entries)
        },
        "images": manifest_entries,
        "skipped": skipped_entries
    }

    os.makedirs(os.path.dirname(MANIFEST_PATH), exist_ok=True)
    with open(MANIFEST_PATH, "w", encoding="utf-8") as out:
        json.dump(manifest_data, out, indent=2)

    print(f"Manifest written to: {MANIFEST_PATH}")
    print(f"Total images cataloged: {len(manifest_entries)}, Skipped: {len(skipped_entries)}")

if __name__ == "__main__":
    main()

