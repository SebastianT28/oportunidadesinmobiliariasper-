/**
 * Bloque 4 (/departamentos): Explorador Geográfico Realista de Distritos en Arequipa
 * Inicialización diferida por IntersectionObserver + posicionamiento inicial instantáneo (0 TBT)
 */
(function () {
    const viewport = document.getElementById('depasMapViewport');
    const stage    = document.getElementById('depasMapStage');
    if (!viewport || !stage) return;

    const MAP_SIZE = 1792;
    const activeSilo = document.documentElement.getAttribute('data-silo-preventa') || '';
    const DISTRICTS_POLY = {"yanahuara":[[[749,1013],[752,1023],[754,1029],[759,1032],[786,1045],[790,1048],[820,1063],[825,1066],[839,1078],[842,1074],[844,1075],[854,1076],[862,1077],[870,1078],[879,1075],[885,1073],[896,1070],[902,1068],[908,1067],[914,1068],[914,1066],[916,1061],[918,1057],[919,1055],[922,1046],[921,1042],[919,1034],[917,1026],[916,1023],[914,1015],[914,1012],[915,1010],[922,1008],[924,1003],[930,991],[932,987],[935,982],[941,971],[947,963],[956,953],[964,944],[968,938],[970,934],[970,931],[969,928],[970,926],[972,925],[975,923],[976,920],[980,920],[982,921],[986,924],[990,915],[993,917],[1000,920],[1003,913],[1010,894],[1011,890],[1016,890],[1021,890],[1026,890],[1030,890],[1033,889],[1034,887],[1037,887],[1041,889],[1044,886],[1047,880],[1050,876],[1052,875],[1060,878],[1062,873],[1074,837],[1077,827],[1078,824],[1084,809],[1084,807],[1088,797],[1091,787],[1095,774],[1096,768],[1097,763],[1100,761],[1103,762],[1106,762],[1109,756],[1110,751],[1114,750],[1117,750],[1120,748],[1122,729],[1124,718],[1127,708],[1130,702],[1133,696],[1135,688],[1139,664],[1142,655],[1138,647],[1129,621],[1126,614],[1120,585],[1120,576],[1113,574],[1111,572],[1107,574],[1106,578],[1105,580],[1107,594],[1104,601],[1108,609],[1108,622],[1106,625],[1107,627],[1106,635],[1108,661],[1107,680],[1102,697],[1098,710],[1096,717],[1093,724],[1088,734],[1084,740],[1081,747],[1079,751],[1076,753],[1074,756],[1073,760],[1071,767],[1067,769],[1060,768],[1058,778],[1044,776],[1037,775],[1031,771],[1030,770],[1029,768],[1026,772],[1025,778],[1019,796],[1009,793],[1003,791],[1002,795],[998,806],[992,825],[985,846],[992,847],[987,858],[989,864],[985,874],[983,874],[975,877],[972,878],[965,882],[956,887],[950,889],[946,888],[943,887],[940,886],[937,883],[933,880],[931,878],[931,872],[931,869],[931,867],[929,865],[927,863],[925,862],[922,861],[920,860],[918,859],[915,859],[911,858],[908,858],[904,858],[902,859],[901,860],[899,862],[894,869],[891,871],[883,875],[876,877],[869,879],[868,880],[844,892],[831,898],[829,903],[828,907],[826,920],[830,932],[830,943],[823,951],[806,960],[780,978],[758,995],[749,1013]]],"cayma":[[[864,312],[865,316],[866,319],[871,327],[878,332],[881,335],[889,346],[899,359],[898,366],[900,376],[897,383],[894,390],[894,395],[897,411],[900,425],[900,434],[899,440],[897,443],[895,448],[892,455],[889,461],[888,470],[888,481],[890,494],[892,497],[897,513],[901,545],[901,557],[902,563],[904,575],[908,586],[909,591],[916,613],[916,626],[916,630],[913,638],[900,655],[897,662],[890,683],[890,692],[891,697],[891,701],[892,704],[898,714],[900,716],[906,726],[910,742],[914,748],[915,753],[913,768],[910,776],[908,784],[908,788],[909,793],[911,798],[915,804],[917,810],[921,826],[922,838],[923,851],[922,855],[922,861],[925,862],[927,863],[929,865],[931,867],[931,869],[931,872],[931,877],[933,880],[937,883],[940,886],[943,887],[946,888],[950,889],[956,887],[965,882],[972,878],[975,877],[983,874],[985,874],[989,864],[987,858],[992,847],[985,846],[992,825],[998,806],[1002,795],[1003,791],[1009,793],[1019,796],[1025,778],[1026,772],[1028,768],[1030,770],[1031,771],[1037,775],[1044,776],[1058,778],[1060,768],[1067,769],[1071,767],[1073,760],[1074,756],[1076,753],[1079,751],[1081,747],[1084,740],[1088,734],[1093,724],[1096,717],[1098,710],[1102,697],[1107,680],[1108,661],[1106,635],[1107,627],[1106,625],[1108,622],[1108,609],[1104,601],[1107,594],[1105,580],[1106,578],[1107,574],[1111,572],[1110,570],[1103,558],[1102,550],[1099,542],[1097,538],[1096,535],[1095,529],[1099,521],[1101,512],[1099,506],[1099,502],[1098,490],[1099,487],[1098,484],[1096,475],[1094,472],[1095,469],[1103,463],[1108,457],[1109,451],[1109,446],[1110,443],[1110,438],[1105,433],[1104,430],[1102,428],[1101,423],[1098,421],[1094,417],[1093,410],[1098,403],[1098,396],[1103,389],[1104,384],[1106,378],[1109,375],[1109,364],[1109,328],[1106,312],[1110,296],[1117,285],[1117,274],[1113,264],[1115,251],[1115,241],[1113,235],[1126,223],[1130,214],[1127,198],[1127,190],[1127,186],[1123,180],[1126,175],[1137,174],[1140,168],[1141,160],[1141,146],[1155,131],[1158,124],[1161,115],[1165,110],[1170,103],[1174,96],[1177,93],[1187,84],[1191,81],[1199,68],[1205,63],[1216,58],[1221,55],[1230,49],[1238,48],[1241,51],[1250,51],[1258,47],[1272,46],[1278,43],[1290,21],[1302,18],[1309,17],[1314,12],[1317,8],[1321,-10],[1324,-14],[1327,-15],[1335,-17],[1344,-23],[1346,-25],[1355,-20],[1363,-21],[1373,-22],[1384,-22],[1393,-26],[1405,-40],[1421,-45],[1431,-39],[1446,-43],[1452,-54],[1458,-65],[1464,-69],[1468,-74],[1469,-80],[992,-80],[990,-73],[990,-64],[990,-58],[992,-49],[994,-27],[994,-12],[993,-5],[989,3],[978,15],[973,22],[968,26],[968,41],[966,44],[963,49],[957,55],[944,67],[935,75],[923,80],[921,85],[920,89],[915,102],[915,117],[916,124],[909,141],[907,144],[904,146],[901,148],[902,150],[895,172],[887,195],[883,208],[878,235],[878,243],[878,246],[876,251],[874,259],[872,265],[871,268],[870,271],[869,275],[866,285],[865,300],[864,307],[864,312]]],"cerro_colorado":[[[-80,954],[-77,954],[-74,954],[-68,952],[-66,952],[-63,952],[-60,952],[-55,947],[-53,942],[-50,942],[-42,947],[-26,948],[-8,951],[5,957],[10,958],[15,958],[16,958],[20,958],[28,958],[44,958],[55,958],[62,958],[65,957],[70,956],[85,953],[99,950],[102,949],[105,949],[113,947],[138,941],[143,939],[148,937],[155,934],[172,927],[182,922],[185,922],[187,921],[190,921],[194,921],[196,920],[201,919],[205,918],[210,918],[213,918],[217,920],[220,921],[222,921],[224,920],[230,914],[232,912],[234,910],[241,907],[252,901],[259,902],[261,901],[263,900],[265,897],[270,893],[275,890],[275,895],[272,900],[264,909],[258,919],[251,928],[242,942],[234,956],[216,978],[204,993],[201,1002],[196,1018],[199,1020],[198,1022],[201,1024],[214,1027],[227,1033],[240,1040],[250,1047],[267,1062],[290,1057],[307,1055],[327,1052],[351,1050],[364,1048],[392,1046],[468,1040],[473,1039],[479,1039],[482,1039],[504,1037],[519,1036],[523,1036],[532,1035],[550,1033],[572,1031],[594,1030],[598,1029],[622,1027],[648,1025],[656,1025],[671,1024],[687,1023],[701,1022],[714,1021],[727,1019],[732,1019],[742,1020],[754,1029],[752,1023],[749,1013],[758,995],[780,978],[806,960],[823,951],[830,943],[830,932],[826,920],[828,908],[829,903],[831,898],[844,892],[868,880],[869,879],[876,877],[883,875],[890,872],[894,869],[898,862],[901,860],[902,859],[904,858],[908,858],[911,858],[915,859],[918,859],[920,860],[922,861],[922,855],[923,851],[922,838],[921,826],[917,810],[915,804],[911,798],[909,793],[908,788],[908,784],[910,776],[913,768],[915,753],[914,748],[910,742],[906,726],[900,716],[898,714],[892,704],[891,701],[891,697],[890,694],[890,683],[897,662],[900,655],[913,638],[916,630],[916,626],[916,613],[909,591],[908,586],[904,575],[902,563],[901,557],[901,545],[897,513],[892,497],[890,494],[888,481],[888,470],[889,461],[892,455],[895,448],[897,443],[899,440],[900,434],[900,425],[897,411],[894,395],[894,390],[896,383],[900,376],[898,366],[899,359],[889,346],[882,336],[878,332],[872,328],[866,319],[865,316],[864,312],[864,307],[865,300],[866,285],[869,275],[870,271],[871,268],[872,265],[874,259],[876,251],[878,246],[878,243],[878,235],[883,208],[887,195],[895,172],[902,150],[901,148],[904,146],[907,144],[909,141],[916,124],[915,117],[915,102],[920,89],[921,85],[923,80],[935,75],[944,67],[957,55],[963,49],[966,44],[968,41],[968,26],[973,22],[978,15],[989,3],[992,-4],[994,-12],[994,-27],[992,-49],[990,-57],[990,-64],[990,-73],[992,-80],[206,-80],[206,-78],[200,-60],[193,-38],[190,-32],[186,-24],[181,-19],[173,-11],[170,-7],[157,6],[145,23],[140,30],[129,53],[114,78],[111,85],[109,96],[106,101],[95,115],[86,123],[82,128],[78,133],[72,146],[61,162],[54,172],[43,192],[38,203],[26,221],[16,235],[12,243],[9,249],[4,256],[1,262],[-2,267],[-3,270],[-10,288],[-12,294],[-13,302],[-15,306],[-15,311],[-19,343],[-22,357],[-22,366],[-23,370],[-23,375],[-23,384],[-27,391],[-29,398],[-33,415],[-39,428],[-46,441],[-59,460],[-68,475],[-73,485],[-74,488],[-78,504],[-80,514],[-80,522],[-80,524]]],"bustamante":[[[970,1307],[972,1309],[976,1316],[989,1332],[996,1340],[999,1344],[1001,1346],[1001,1354],[1000,1358],[996,1361],[992,1361],[990,1365],[987,1368],[980,1375],[979,1383],[983,1390],[988,1394],[991,1398],[993,1403],[1001,1409],[1009,1416],[1011,1416],[1016,1418],[1022,1418],[1026,1418],[1031,1419],[1035,1421],[1038,1422],[1046,1422],[1056,1421],[1061,1421],[1062,1419],[1064,1417],[1062,1415],[1061,1413],[1061,1407],[1064,1396],[1059,1393],[1066,1380],[1064,1378],[1065,1375],[1080,1360],[1082,1358],[1079,1353],[1083,1351],[1088,1347],[1091,1341],[1094,1338],[1096,1336],[1099,1335],[1102,1334],[1104,1334],[1113,1336],[1103,1381],[1099,1396],[1109,1398],[1117,1400],[1120,1400],[1126,1401],[1130,1400],[1134,1398],[1138,1398],[1141,1397],[1154,1392],[1158,1390],[1161,1399],[1164,1400],[1165,1403],[1167,1408],[1170,1410],[1177,1414],[1185,1417],[1191,1420],[1201,1423],[1204,1424],[1204,1427],[1202,1433],[1199,1437],[1196,1443],[1197,1446],[1199,1453],[1201,1453],[1207,1451],[1221,1460],[1224,1459],[1228,1471],[1232,1482],[1252,1494],[1256,1496],[1259,1496],[1304,1494],[1308,1496],[1309,1497],[1313,1500],[1314,1501],[1314,1504],[1310,1515],[1308,1523],[1308,1526],[1307,1532],[1304,1544],[1318,1546],[1321,1549],[1322,1557],[1332,1588],[1345,1601],[1348,1612],[1352,1624],[1370,1642],[1402,1626],[1414,1613],[1427,1606],[1437,1602],[1450,1599],[1465,1594],[1469,1593],[1476,1592],[1490,1589],[1501,1583],[1511,1578],[1511,1564],[1489,1502],[1475,1481],[1470,1471],[1464,1462],[1460,1456],[1450,1442],[1445,1435],[1436,1409],[1431,1396],[1430,1394],[1427,1391],[1419,1388],[1407,1385],[1404,1383],[1402,1380],[1401,1370],[1398,1366],[1378,1334],[1369,1316],[1365,1308],[1362,1305],[1359,1300],[1355,1292],[1353,1288],[1351,1282],[1345,1270],[1338,1253],[1334,1243],[1331,1220],[1331,1216],[1337,1197],[1344,1165],[1345,1158],[1346,1147],[1347,1138],[1349,1124],[1350,1114],[1349,1101],[1306,1102],[1274,1110],[1264,1112],[1262,1112],[1259,1112],[1250,1114],[1246,1116],[1244,1116],[1232,1121],[1229,1122],[1224,1123],[1222,1124],[1219,1127],[1210,1136],[1203,1142],[1196,1146],[1188,1151],[1164,1166],[1159,1169],[1144,1176],[1139,1178],[1135,1180],[1133,1181],[1128,1183],[1121,1185],[1112,1191],[1106,1197],[1096,1205],[1076,1218],[1073,1220],[1064,1222],[1057,1224],[1052,1226],[1042,1232],[1032,1234],[1029,1235],[1010,1242],[1011,1244],[1019,1248],[1032,1250],[1034,1251],[1033,1254],[1031,1257],[1030,1260],[1028,1260],[1024,1260],[1021,1261],[1018,1263],[1014,1266],[1011,1270],[1007,1276],[1004,1280],[990,1290],[977,1302],[973,1304],[971,1306]]]};

    const ALL_PROJECTS = [
        { id: 'misti',    dist: 'yanahuara',      name: 'Mirador del Misti',     url: '/departamentos/proyecto-mirador',       x: 1033, y: 851  },
        { id: 'catalina', dist: 'yanahuara',      name: 'Mirador Sta. Catalina', url: '/departamentos/mirador-santa-catalina', x: 965,  y: 800  },
        { id: 'altamira', dist: 'cayma',          name: 'Altamira Residencial',  url: '/departamentos/proyecto-altamira',      x: 971,  y: 715  },
        { id: 'arces',    dist: 'cayma',          name: 'Residencial Los Arces', url: '/departamentos/residencial-los-arces',  x: 979,  y: 599  },
        { id: 'parque',   dist: 'cerro_colorado', name: 'Parque Real',           url: '/departamentos/proyecto-parque-real',   x: 732,  y: 660  },
        { id: 'alba',     dist: 'bustamante',     name: 'Edificio Alba',         url: '/departamentos/edificio-alba',          x: 1308, y: 1288 }
    ];

    const PROJECTS = ALL_PROJECTS.filter(p => !(activeSilo === 'edificio-zentra' && p.id === 'alba'));

    const DISTRICT_META = {
        yanahuara: {
            filterVal: 'yanahuara',
            label: 'Yanahuara, Arequipa',
            sub: 'Límite distrital oficial · 2 proyectos activos',
            bottomHtml: 'Proyectos en Yanahuara: <strong>Mirador del Misti</strong> · <strong>Mirador de Santa Catalina</strong>',
            cta: 'Filtrar Yanahuara →',
            cx: 965, cy: 830, scale: 0.92
        },
        cayma: {
            filterVal: 'cayma',
            label: 'Cayma, Arequipa',
            sub: 'Límite distrital oficial · 2 proyectos activos',
            bottomHtml: 'Proyectos en Cayma: <strong>Altamira Residencial</strong> · <strong>Residencial Los Arces</strong>',
            cta: 'Filtrar Cayma →',
            cx: 1035, cy: 520, scale: 0.65
        },
        cerro_colorado: {
            filterVal: 'cerro colorado',
            label: 'Cerro Colorado, Arequipa',
            sub: 'Límite distrital oficial · Expansión residencial norte',
            bottomHtml: 'Proyecto destacado en Cerro Colorado: <strong>Parque Real</strong>',
            cta: 'Filtrar Cerro Colorado →',
            cx: 565, cy: 590, scale: 0.52
        },
        bustamante: {
            filterVal: 'bustamante',
            label: 'J.L. Bustamante y Rivero, Arequipa',
            sub: activeSilo === 'edificio-zentra'
                ? 'Límite distrital oficial · Eje Lambramani y Porongoche'
                : 'Límite distrital oficial · Preventa Smart activa',
            bottomHtml: activeSilo === 'edificio-zentra'
                ? 'Zona residencial consolidada: <strong>Urb. Santa Catalina · Av. Dolores</strong>'
                : 'Proyecto destacado en Bustamante y Rivero: <strong>Edificio Alba</strong>',
            cta: 'Filtrar Bustamante →',
            cx: 1240, cy: 1365, scale: 0.86
        }
    };

    const DISTRICT_KEYS = ['yanahuara', 'cayma', 'cerro_colorado', 'bustamante'];

    let activeDistrict = 'yanahuara';
    let isSatellite    = false;
    let mapBooted      = false;
    let cam            = { x: 0, y: 0, scale: 0.80 };
    let animId         = null;

    const imgRoad        = document.getElementById('depasImgRoad');
    const imgSat         = document.getElementById('depasImgSat');
    const layerThumb     = document.getElementById('depasLayerThumb');
    const layerLabel     = document.getElementById('depasLayerLabel');
    const searchTitle    = document.getElementById('depasGmapTitle');
    const searchSub      = document.getElementById('depasGmapSub');
    const bottomText     = document.getElementById('depasBottomProjects');
    const bottomFilterEl = document.getElementById('depasBottomFilterBtn');
    const inactiveGroup  = document.getElementById('depasInactivePolys');
    const activeHalo     = document.getElementById('depasActiveHalo');
    const activeFill     = document.getElementById('depasActiveFill');
    const spotlightMask  = document.getElementById('depasSpotlightMask');
    const pinsGroup      = document.getElementById('depasProjectPins');

    function ensureRoadLayerLoaded() {
        if (imgRoad && imgRoad.hasAttribute('data-src')) {
            imgRoad.src = imgRoad.getAttribute('data-src');
            imgRoad.removeAttribute('data-src');
        }
    }

    function ringsToPath(rings) {
        return rings.map(ring =>
            ring.map((pt, idx) => (idx === 0 ? 'M' : 'L') + pt[0] + ',' + pt[1]).join(' ') + ' Z'
        ).join(' ');
    }

    function renderPolygons() {
        inactiveGroup.innerHTML = '';
        const activePath = ringsToPath(DISTRICTS_POLY[activeDistrict]);
        activeHalo.setAttribute('d', activePath);
        activeFill.setAttribute('d', activePath);

        if (isSatellite) {
            activeFill.setAttribute('fill', 'rgba(56, 189, 248, 0.20)');
            activeFill.setAttribute('stroke', '#38bdf8');
            activeHalo.setAttribute('stroke', '#0a1b3d');
            spotlightMask.setAttribute('fill', 'rgba(6, 18, 41, 0.32)');
        } else {
            activeFill.setAttribute('fill', 'rgba(8, 122, 196, 0.15)');
            activeFill.setAttribute('stroke', '#087ac4');
            activeHalo.setAttribute('stroke', '#ffffff');
            spotlightMask.setAttribute('fill', 'rgba(10, 27, 61, 0.10)');
        }

        const outerRect = `M -200,-200 L ${MAP_SIZE + 200},-200 L ${MAP_SIZE + 200},${MAP_SIZE + 200} L -200,${MAP_SIZE + 200} Z `;
        spotlightMask.setAttribute('d', outerRect + activePath);

        DISTRICT_KEYS.forEach(key => {
            if (key === activeDistrict) return;
            const p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            p.setAttribute('d', ringsToPath(DISTRICTS_POLY[key]));
            p.setAttribute('fill', 'rgba(15, 23, 42, 0.01)');
            p.setAttribute('stroke', isSatellite ? 'rgba(255,255,255,0.45)' : 'rgba(100,116,139,0.55)');
            p.setAttribute('stroke-width', '2');
            p.setAttribute('stroke-dasharray', '6 5');
            p.setAttribute('class', 'depas-map-poly');
            p.addEventListener('click', (e) => {
                e.stopPropagation();
                focusDistrict(key, false);
            });
            inactiveGroup.appendChild(p);
        });

        renderPins();
    }

    function renderPins() {
        pinsGroup.innerHTML = '';
        const invScale = Math.max(0.75, Math.min(1.45, 0.85 / cam.scale));

        PROJECTS.forEach(proj => {
            const isCurrent = proj.dist === activeDistrict;
            const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
            g.setAttribute('transform', `translate(${proj.x}, ${proj.y}) scale(${invScale})`);
            g.style.cursor = 'pointer';

            g.addEventListener('click', (e) => {
                e.stopPropagation();
                if (isCurrent && proj.url) {
                    window.location.href = proj.url;
                } else {
                    focusDistrict(proj.dist, false);
                }
            });

            if (isCurrent) {
                g.innerHTML = `<g filter="url(#depasPinDrop)"><rect x="-72" y="-37" width="144" height="27" rx="13.5" fill="#0a1b3d" stroke="#97DEFA" stroke-width="1.5"/><text x="0" y="-19.5" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="600" font-family="Kanit, sans-serif">${proj.name}</text><path d="M -5,-10 L 5,-10 L 0,-2 Z" fill="#0a1b3d"/><circle cx="0" cy="0" r="5.5" fill="#087ac4" stroke="#ffffff" stroke-width="2"/></g>`;
            } else {
                g.innerHTML = `<circle cx="0" cy="0" r="5" fill="#64748b" stroke="#ffffff" stroke-width="1.8" opacity="0.82"/>`;
            }
            pinsGroup.appendChild(g);
        });
    }

    function applyTransform() {
        const vw = viewport.clientWidth || 540;
        const vh = viewport.clientHeight || 455;
        const minX = vw - MAP_SIZE * cam.scale;
        const minY = vh - MAP_SIZE * cam.scale;
        cam.x = Math.min(0, Math.max(minX, cam.x));
        cam.y = Math.min(0, Math.max(minY, cam.y));
        stage.style.transform = `translate3d(${cam.x}px, ${cam.y}px, 0) scale(${cam.scale})`;
    }

    function flyTo(cx, cy, targetScale, instant) {
        const vw = viewport.clientWidth || 540;
        const vh = viewport.clientHeight || 455;
        const minScale = Math.max(vw / MAP_SIZE, vh / MAP_SIZE, 0.32);
        const s = Math.max(minScale, Math.min(1.5, targetScale));
        const targetX = vw / 2 - cx * s;
        const targetY = vh / 2 - cy * s;

        if (animId) cancelAnimationFrame(animId);

        if (instant) {
            cam.scale = s;
            cam.x = targetX;
            cam.y = targetY;
            applyTransform();
            renderPins();
            return;
        }

        const startX = cam.x, startY = cam.y, startS = cam.scale;
        const startTime = performance.now();
        const duration = 500;

        function step(now) {
            const t = Math.min(1, (now - startTime) / duration);
            const ease = 1 - Math.pow(1 - t, 3);
            cam.scale = startS + (s - startS) * ease;
            cam.x = startX + (targetX - startX) * ease;
            cam.y = startY + (targetY - startY) * ease;
            applyTransform();
            renderPins();
            if (t < 1) animId = requestAnimationFrame(step);
        }
        animId = requestAnimationFrame(step);
    }

    function focusDistrict(key, instant) {
        if (!DISTRICT_META[key]) return;
        ensureRoadLayerLoaded();
        mapBooted = true;
        activeDistrict = key;
        const meta = DISTRICT_META[key];

        if (searchTitle) searchTitle.textContent = meta.label;
        if (searchSub) searchSub.textContent = meta.sub;
        if (bottomText) bottomText.innerHTML = meta.bottomHtml;
        if (bottomFilterEl) bottomFilterEl.textContent = meta.cta;

        DISTRICT_KEYS.forEach(k => {
            const card = document.getElementById('depas-dcard-' + k);
            const pill = document.getElementById('depas-dpill-' + k);
            if (card) card.classList.toggle('is-active', k === key);
            if (pill) pill.classList.toggle('is-active', k === key);
        });

        renderPolygons();
        flyTo(meta.cx, meta.cy, meta.scale, !!instant);
    }

    function zoomBy(factor) {
        const vw = viewport.clientWidth || 540;
        const vh = viewport.clientHeight || 455;
        const centerMapX = (vw / 2 - cam.x) / cam.scale;
        const centerMapY = (vh / 2 - cam.y) / cam.scale;
        flyTo(centerMapX, centerMapY, cam.scale * factor, false);
    }

    document.querySelectorAll('[data-map-district]').forEach(el => {
        const key = el.getAttribute('data-map-district');
        el.addEventListener('click', () => focusDistrict(key, false));
        if (el.classList.contains('depas-distrito-box')) {
            el.addEventListener('mouseenter', () => {
                if (window.innerWidth > 992 && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                    focusDistrict(key, false);
                }
            });
        }
    });

    document.getElementById('depasMapOverviewBtn')?.addEventListener('click', () => {
        ensureRoadLayerLoaded();
        flyTo(920, 920, 0.36, false);
    });

    document.getElementById('depasZoomIn')?.addEventListener('click', () => zoomBy(1.25));
    document.getElementById('depasZoomOut')?.addEventListener('click', () => zoomBy(0.8));

    document.getElementById('depasLayerSwitch')?.addEventListener('click', () => {
        isSatellite = !isSatellite;
        if (isSatellite && imgSat && imgSat.hasAttribute('data-src')) {
            imgSat.src = imgSat.getAttribute('data-src');
            imgSat.removeAttribute('data-src');
        }
        ensureRoadLayerLoaded();
        if (imgRoad) imgRoad.style.display = isSatellite ? 'none' : 'block';
        if (imgSat) imgSat.style.display = isSatellite ? 'block' : 'none';
        if (layerThumb) {
            layerThumb.src = isSatellite ? '/img/sections/gmap-road-thumb.webp' : '/img/sections/gmap-sat-thumb.webp';
        }
        if (layerLabel) layerLabel.textContent = isSatellite ? 'Mapa' : 'Satélite';
        renderPolygons();
    });

    bottomFilterEl?.addEventListener('click', () => {
        const meta = DISTRICT_META[activeDistrict];
        const filterDistrito = document.getElementById('filter-distrito');
        const filterEtapa    = document.getElementById('filter-etapa');
        const filterDorm     = document.getElementById('filter-dorm');

        if (filterDistrito) filterDistrito.value = meta.filterVal;
        if (filterEtapa) {
            filterEtapa.value = (activeDistrict === 'bustamante' && activeSilo === 'edificio-alba') ? 'preventa' : 'todas';
        }
        if (filterDorm) filterDorm.value = '';
        if (typeof window.applyFilters === 'function') {
            window.applyFilters();
        }
        document.querySelector('.catalog-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    let isDragging = false, dragStartX = 0, dragStartY = 0, camStartX = 0, camStartY = 0;

    viewport.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button') || e.target.closest('.depas-gmap-ctrl')) return;
        if (animId) cancelAnimationFrame(animId);
        isDragging = true;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        camStartX  = cam.x;
        camStartY  = cam.y;
        viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        cam.x = camStartX + (e.clientX - dragStartX);
        cam.y = camStartY + (e.clientY - dragStartY);
        applyTransform();
    });

    viewport.addEventListener('pointerup', () => { isDragging = false; });
    viewport.addEventListener('pointercancel', () => { isDragging = false; });
    window.addEventListener('resize', () => { if (mapBooted) applyTransform(); }, { passive: true });

    const currentFilterDist = (document.getElementById('filter-distrito')?.value || '').toLowerCase();
    const urlMap = { 'yanahuara': 'yanahuara', 'cayma': 'cayma', 'cerro colorado': 'cerro_colorado', 'bustamante': 'bustamante' };
    const startDistrict = urlMap[currentFilterDist] || (activeSilo === 'edificio-alba' ? 'bustamante' : 'yanahuara');

    function bootMap() {
        if (mapBooted) return;
        focusDistrict(startDistrict, true);
    }

    if ('IntersectionObserver' in window) {
        const mapObs = new IntersectionObserver((entries, obs) => {
            if (entries.some(e => e.isIntersecting)) {
                bootMap();
                obs.disconnect();
            }
        }, { rootMargin: '450px 0px' });
        mapObs.observe(viewport);
    } else {
        bootMap();
    }
})();
