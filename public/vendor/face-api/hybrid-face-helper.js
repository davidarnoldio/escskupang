window.HybridFace = (() => {
    let loadPromise = null;

    async function loadModels(modelUrl = '/models/face-api') {
        if (!window.faceapi) {
            throw new Error('Library face-api belum termuat.');
        }
        if (!loadPromise) {
            loadPromise = Promise.all([
                window.faceapi.nets.tinyFaceDetector.loadFromUri(modelUrl),
                window.faceapi.nets.faceLandmark68TinyNet.loadFromUri(modelUrl),
                window.faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl),
            ]).catch((err) => {
                loadPromise = null;
                throw err;
            });
        }
        return loadPromise;
    }

    async function detectSingleDescriptor(videoEl) {
        if (!videoEl || videoEl.readyState < 2 || videoEl.videoWidth === 0) {
            return null;
        }
        const options = new window.faceapi.TinyFaceDetectorOptions({
            inputSize: 320,
            scoreThreshold: 0.35,
        });
        const detection = await window.faceapi
            .detectSingleFace(videoEl, options)
            .withFaceLandmarks(true)
            .withFaceDescriptor();

        if (!detection || !detection.descriptor) {
            return null;
        }

        return {
            descriptor: Array.from(detection.descriptor),
            box: detection.detection.box,
            score: detection.detection.score,
        };
    }

    function euclideanDistance(a, b) {
        if (!a || !b || a.length !== b.length) return 1.0;
        let sum = 0;
        for (let i = 0; i < a.length; i++) {
            const diff = a[i] - b[i];
            sum += diff * diff;
        }
        return Math.sqrt(sum);
    }

    function matchAgainstSaved(liveDescriptor, savedDescriptors, threshold = 0.58) {
        if (!Array.isArray(liveDescriptor) || !Array.isArray(savedDescriptors) || savedDescriptors.length === 0) {
            return { matched: false, bestDistance: 1.0, similarity: 0 };
        }

        // Normalize: allow either single [128 floats] or nested [[128 floats], ...]
        const samples = Array.isArray(savedDescriptors[0]) ? savedDescriptors : [savedDescriptors];
        let bestDistance = 1.0;

        for (const sample of samples) {
            const dist = euclideanDistance(liveDescriptor, sample);
            if (dist < bestDistance) {
                bestDistance = dist;
            }
        }

        // Convert distance (0.0 = identical, ~0.56 = boundary, >=1.0 = different) into intuitive 0-100% score
        const similarity = Math.max(0, Math.min(100, Math.round((1 - bestDistance) * 100)));

        return {
            matched: bestDistance <= threshold,
            bestDistance: Number(bestDistance.toFixed(4)),
            similarity,
        };
    }

    function findBestMatch(liveDescriptor, registeredPeople, threshold = 0.56) {
        if (!Array.isArray(liveDescriptor) || !Array.isArray(registeredPeople) || registeredPeople.length === 0) {
            return { matched: false, person: null, bestDistance: 1.0, similarity: 0 };
        }

        let bestPerson = null;
        let bestDistance = 1.0;

        for (const person of registeredPeople) {
            if (!person || !Array.isArray(person.descriptors) || person.descriptors.length === 0) {
                continue;
            }
            const res = matchAgainstSaved(liveDescriptor, person.descriptors, threshold);
            if (res.bestDistance < bestDistance) {
                bestDistance = res.bestDistance;
                bestPerson = person;
            }
        }

        const similarity = Math.max(0, Math.min(100, Math.round((1 - bestDistance) * 100)));

        return {
            matched: bestPerson !== null && bestDistance <= threshold,
            person: bestPerson,
            bestDistance: Number(bestDistance.toFixed(4)),
            similarity,
        };
    }

    return {
        loadModels,
        detectSingleDescriptor,
        matchAgainstSaved,
        findBestMatch,
    };
})();
