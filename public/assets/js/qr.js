/* Bộ mã hóa mã QR chuẩn ISO/IEC 18004 (Byte mode, ECC mức M, phiên bản 1 đến 10) xuất SVG ngoại tuyến */
(function () {
    'use strict';

    // Bảng thông số ECC mức M cho phiên bản 1..10: [tổng codeword dữ liệu, số ECC mỗi khối, khối nhóm 1, dữ liệu khối 1, khối nhóm 2, dữ liệu khối 2]
    const VERSION_M = [
        null,
        [16, 10, 1, 16, 0, 0],
        [28, 16, 1, 28, 0, 0],
        [44, 26, 1, 44, 0, 0],
        [64, 18, 2, 32, 0, 0],
        [86, 24, 2, 43, 0, 0],
        [108, 16, 4, 27, 0, 0],
        [124, 18, 4, 31, 0, 0],
        [154, 22, 2, 38, 2, 39],
        [182, 22, 3, 36, 2, 37],
        [216, 26, 4, 43, 1, 44],
    ];

    const ALIGN_POS = [
        null,
        [],
        [6, 18],
        [6, 22],
        [6, 26],
        [6, 30],
        [6, 34],
        [6, 22, 38],
        [6, 24, 42],
        [6, 26, 46],
        [6, 28, 50],
    ];

    // Bảng log/exp trong trường Galois GF(256) với đa thức sinh 0x11D
    const GF_EXP = new Uint8Array(512);
    const GF_LOG = new Uint8Array(256);
    let x = 1;
    for (let i = 0; i < 255; i++) {
        GF_EXP[i] = x;
        GF_LOG[x] = i;
        x <<= 1;
        if (x & 0x100) x ^= 0x11d;
    }
    for (let i = 255; i < 512; i++) {
        GF_EXP[i] = GF_EXP[i - 255];
    }

    function gfMul(a, b) {
        if (a === 0 || b === 0) return 0;
        return GF_EXP[GF_LOG[a] + GF_LOG[b]];
    }

    function rsGeneratorPoly(degree) {
        let poly = [1];
        for (let i = 0; i < degree; i++) {
            const next = new Array(poly.length + 1).fill(0);
            const root = GF_EXP[i];
            for (let j = 0; j < poly.length; j++) {
                next[j] ^= poly[j];
                next[j + 1] ^= gfMul(poly[j], root);
            }
            poly = next;
        }
        return poly;
    }

    function rsCompute(data, ecCount) {
        const gen = rsGeneratorPoly(ecCount);
        const rem = new Uint8Array(ecCount);
        for (let i = 0; i < data.length; i++) {
            const factor = data[i] ^ rem[0];
            for (let j = 0; j < ecCount - 1; j++) {
                rem[j] = rem[j + 1] ^ gfMul(gen[j + 1], factor);
            }
            rem[ecCount - 1] = gfMul(gen[ecCount], factor);
        }
        return Array.from(rem);
    }

    function encodeUtf8(str) {
        return Array.from(new TextEncoder().encode(str));
    }

    function pickVersion(byteLen) {
        for (let v = 1; v <= 10; v++) {
            const cap = VERSION_M[v][0];
            const overhead = v <= 9 ? 2 : 3;
            if (byteLen + overhead <= cap) {
                return v;
            }
        }
        return 10;
    }

    function buildCodewords(bytes, version) {
        const [totalData, ecPerBlock, g1Count, g1Len, g2Count, g2Len] = VERSION_M[version];
        const bits = [];
        const pushBits = (val, len) => {
            for (let i = len - 1; i >= 0; i--) {
                bits.push((val >>> i) & 1);
            }
        };

        // Chế độ Byte (0100)
        pushBits(0b0100, 4);
        pushBits(bytes.length, version <= 9 ? 8 : 16);
        for (const b of bytes) pushBits(b, 8);

        const maxBits = totalData * 8;
        const term = Math.min(4, maxBits - bits.length);
        for (let i = 0; i < term; i++) bits.push(0);
        while (bits.length % 8 !== 0) bits.push(0);

        const dataBytes = [];
        for (let i = 0; i < bits.length; i += 8) {
            let byte = 0;
            for (let j = 0; j < 8; j++) byte = (byte << 1) | bits[i + j];
            dataBytes.push(byte);
        }

        const pads = [0xec, 0x11];
        let p = 0;
        while (dataBytes.length < totalData) {
            dataBytes.push(pads[p & 1]);
            p++;
        }

        const blocks = [];
        const ecs = [];
        let offset = 0;
        for (let i = 0; i < g1Count; i++) {
            const blk = dataBytes.slice(offset, offset + g1Len);
            offset += g1Len;
            blocks.push(blk);
            ecs.push(rsCompute(blk, ecPerBlock));
        }
        for (let i = 0; i < g2Count; i++) {
            const blk = dataBytes.slice(offset, offset + g2Len);
            offset += g2Len;
            blocks.push(blk);
            ecs.push(rsCompute(blk, ecPerBlock));
        }

        const result = [];
        const maxDataLen = Math.max(g1Len, g2Len);
        for (let i = 0; i < maxDataLen; i++) {
            for (const blk of blocks) {
                if (i < blk.length) result.push(blk[i]);
            }
        }
        for (let i = 0; i < ecPerBlock; i++) {
            for (const ec of ecs) {
                result.push(ec[i]);
            }
        }
        return result;
    }

    function createMatrix(version, codewords) {
        const size = version * 4 + 17;
        const mod = Array.from({ length: size }, () => new Int8Array(size));
        const isFunc = Array.from({ length: size }, () => new Uint8Array(size));

        const setFunc = (r, c, dark) => {
            if (r < 0 || r >= size || c < 0 || c >= size) return;
            mod[r][c] = dark ? 1 : 0;
            isFunc[r][c] = 1;
        };

        const placeFinder = (row, col) => {
            for (let dr = -1; dr <= 7; dr++) {
                for (let dc = -1; dc <= 7; dc++) {
                    const r = row + dr;
                    const c = col + dc;
                    if (r < 0 || r >= size || c < 0 || c >= size) continue;
                    const inOuter = dr >= 0 && dr <= 6 && dc >= 0 && dc <= 6;
                    const onBorder = dr === 0 || dr === 6 || dc === 0 || dc === 6;
                    const inCore = dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4;
                    setFunc(r, c, inOuter && (onBorder || inCore));
                }
            }
        };

        placeFinder(0, 0);
        placeFinder(0, size - 7);
        placeFinder(size - 7, 0);

        // Đường định chuẩn thời gian (Timing patterns)
        for (let i = 8; i < size - 8; i++) {
            setFunc(6, i, i % 2 === 0);
            setFunc(i, 6, i % 2 === 0);
        }

        // Các ô căn chỉnh (Alignment patterns), chỉ bỏ qua 3 góc trùng với ô định vị (Finder)
        const aligns = ALIGN_POS[version];
        for (const r of aligns) {
            for (const c of aligns) {
                const onFinder = (r <= 8 && c <= 8) || (r <= 8 && c >= size - 8) || (r >= size - 8 && c <= 8);
                if (onFinder) continue;
                for (let dr = -2; dr <= 2; dr++) {
                    for (let dc = -2; dc <= 2; dc++) {
                        const dark = Math.max(Math.abs(dr), Math.abs(dc)) !== 1;
                        setFunc(r + dr, c + dc, dark);
                    }
                }
            }
        }

        // Vùng dành riêng cho thông tin định dạng và phiên bản (không ghi đè đường định chuẩn tại hàng/cột 6)
        for (let i = 0; i < 9; i++) {
            if (i === 6) continue;
            setFunc(8, i, false);
            setFunc(i, 8, false);
        }
        for (let i = 0; i < 8; i++) {
            setFunc(8, size - 1 - i, false);
            setFunc(size - 1 - i, 8, false);
        }
        setFunc(size - 8, 8, true);

        if (version >= 7) {
            let rem = version;
            for (let i = 0; i < 12; i++) {
                rem = (rem << 1) ^ ((rem >>> 11) * 0x1f25);
            }
            const verBits = (version << 12) | rem;
            for (let i = 0; i < 18; i++) {
                const bit = ((verBits >>> i) & 1) !== 0;
                const a = size - 11 + (i % 3);
                const b = Math.floor(i / 3);
                setFunc(a, b, bit);
                setFunc(b, a, bit);
            }
        }

        // Đặt dữ liệu theo đường zic-zac từ phải sang trái
        let bitIdx = 0;
        const totalBits = codewords.length * 8;
        for (let right = size - 1; right >= 1; right -= 2) {
            if (right === 6) right = 5;
            const upward = ((right + 1) & 2) === 0;
            for (let vert = 0; vert < size; vert++) {
                const r = upward ? size - 1 - vert : vert;
                for (let j = 0; j < 2; j++) {
                    const c = right - j;
                    if (isFunc[r][c]) continue;
                    let dark = false;
                    if (bitIdx < totalBits) {
                        dark = ((codewords[bitIdx >>> 3] >>> (7 - (bitIdx & 7))) & 1) !== 0;
                        bitIdx++;
                    }
                    mod[r][c] = dark ? 1 : 0;
                }
            }
        }

        // Áp dụng mặt nạ số 0 ((r + c) % 2 === 0) và ghi thông tin định dạng ECC M (00)
        const mask = 0;
        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                if (!isFunc[r][c] && ((r + c) % 2 === 0)) {
                    mod[r][c] ^= 1;
                }
            }
        }

        const dataFmt = (0b00 << 3) | mask;
        let rem = dataFmt;
        for (let i = 0; i < 10; i++) {
            rem = (rem << 1) ^ ((rem >>> 9) * 0x537);
        }
        const fmtBits = ((dataFmt << 10) | rem) ^ 0x5412;

        // Ghi 15 bit định dạng theo chuẩn ISO/IEC 18004 (bit 14 là MSB -> bit 0 là LSB)
        for (let i = 0; i <= 5; i++) setFunc(8, i, ((fmtBits >>> (14 - i)) & 1) !== 0);
        setFunc(8, 7, ((fmtBits >>> 8) & 1) !== 0);
        setFunc(8, 8, ((fmtBits >>> 7) & 1) !== 0);
        setFunc(7, 8, ((fmtBits >>> 6) & 1) !== 0);
        for (let i = 0; i <= 5; i++) setFunc(5 - i, 8, ((fmtBits >>> (5 - i)) & 1) !== 0);

        for (let i = 0; i < 7; i++) setFunc(size - 1 - i, 8, ((fmtBits >>> (14 - i)) & 1) !== 0);
        for (let i = 0; i < 8; i++) setFunc(8, size - 8 + i, ((fmtBits >>> (7 - i)) & 1) !== 0);
        setFunc(size - 8, 8, true);

        return mod;
    }

    function toSvg(text) {
        const bytes = encodeUtf8(String(text || ''));
        const version = pickVersion(bytes.length);
        const codewords = buildCodewords(bytes, version);
        const matrix = createMatrix(version, codewords);
        const size = matrix.length;
        const quiet = 4;
        const full = size + quiet * 2;
        let path = '';
        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                if (matrix[r][c] === 1) {
                    path += `M${c + quiet},${r + quiet}h1v1h-1z`;
                }
            }
        }
        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${full} ${full}" shape-rendering="crispEdges"><rect width="${full}" height="${full}" fill="#ffffff"/><path d="${path}" fill="#111111"/></svg>`;
    }

    function renderAll() {
        document.querySelectorAll('[data-qr-value]').forEach((box) => {
            const val = box.getAttribute('data-qr-value') || '';
            if (val) {
                box.innerHTML = toSvg(val);
            }
        });
    }

    window.ICQr = { toSvg, renderAll };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderAll);
    } else {
        renderAll();
    }
})();
