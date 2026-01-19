#!/bin/bash

# Script d'optimisation des images CINETAKA
# Réduit la taille des images pour améliorer les performances

echo "🎬 Optimisation des images CINETAKA..."

cd public/img

# Créer un backup si nécessaire
if [ ! -d "original" ]; then
    echo "📦 Création du dossier de backup..."
    mkdir -p original
    cp *.jpg original/
fi

# Optimiser chaque image
for img in *.jpg; do
    if [ -f "$img" ]; then
        echo "🖼️  Optimisation de $img..."
        
        # Redimensionner à max 1920px de largeur et qualité 85%
        sips -Z 1920 --setProperty formatOptions 85 "$img" > /dev/null 2>&1
        
        size=$(du -h "$img" | cut -f1)
        echo "   ✅ Taille: $size"
    fi
done

echo ""
echo "✨ Optimisation terminée!"
echo "📊 Nouvelles tailles:"
ls -lh *.jpg | awk '{print "   " $9 ": " $5}'
