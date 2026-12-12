// GoviCare 60-Disease Symptom Diagnosis Engine (Corn 20, Tomato 20, Brinjal 20)

export const SYMPTOM_DB = {
  corn: [
    {
      name: "මලකඩ රෝගය (Common Rust)",
      parts: ["leaf"],
      symptoms: ["rust_pustules", "yellowing"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "පත්‍රයේ උඩ සහ යට දෙපැත්තේම රතු-දුඹුරු කුඩා බිබිලි ඇත්දැයි පරීක්ෂා කරන්න.",
      description: "බඩඉරිඟු පත්‍ර දෙපැත්තේම මලකඩ පැහැති කුඩු වැනි බිබිලි ඇති කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කරන්න. රෝගය දැඩි නම් කෘෂිකර්ම උපදෙස් අනුව අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "රෝගයට ප්‍රතිරෝධී බඩඉරිඟු ප්‍රභේද වගා කරන්න."
    },
    {
      name: "දකුණු මලකඩ රෝගය (Southern Rust)",
      parts: ["leaf"],
      symptoms: ["rust_pustules", "yellowing", "drying_blight"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර මතුපිට පමණක් තැඹිලි පැහැති කුඩා බිබිලි ඝනව පිහිටා ඇත්දැයි බලන්න.",
      description: "උණුසුම් හා තෙතමනය වැඩි කාලගුණයේදී ඉතා ඉක්මනින් පැතිරෙන මලකඩ රෝගයකි.",
      treatment: "මුල් අවස්ථාවේදීම කෘෂිකර්ම උපදේශකවරයෙකුගේ උපදෙස් මත සුදුසු දිලීර නාශකයක් භාවිතා කරන්න.",
      prevention: "ප්‍රතිරෝධී ප්‍රභේද භාවිතය සහ වගාව නිතර පරීක්ෂා කිරීම සිදු කරන්න."
    },
    {
      name: "අළු පත්‍ර පුල්ලි රෝගය (Gray Leaf Spot)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පත්‍ර නාරටි අතර සෘජුකෝණාස්‍ර හැඩයේ දිගටි අළු-දුඹුරු පැල්ලම් ඇත්දැයි බලන්න.",
      description: "පහළ පත්‍රවලින් ආරම්භ වී දිගටි අළු පැහැති පුල්ලි ඇති කරන දිලීර රෝගයකි.",
      treatment: "දැඩි ලෙස ආසාදිත පහළ පත්‍ර ඉවත් කරන්න. අවශ්‍ය නම් අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "බෝග මාරුව සිදු කරමින් පසුගිය වගාවේ අපද්‍රව්‍ය ඉවත් කරන්න."
    },
    {
      name: "උතුරු පත්‍ර අංගමාරය (Northern Corn Leaf Blight)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "සිගරට් හැඩයේ දිගටි අළු-කොළ පැල්ලම් (සෙ.මී. 2-15 දිග) ඇත්දැයි බලන්න.",
      description: "පත්‍ර මත දිගටි අළු-දුඹුරු පැල්ලම් ඇති වී පත්‍ර වියළී යන දිලීර රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර විනාශ කරන්න. දැඩි අවස්ථාවල අනුමත දිලීර නාශක යොදන්න.",
      prevention: "ප්‍රතිරෝධී බීජ භාවිතය සහ බෝග මාරුව අනුගමනය කරන්න."
    },
    {
      name: "දකුණු පත්‍ර අංගමාරය (Southern Corn Leaf Blight)",
      parts: ["leaf", "fruit"],
      symptoms: ["dark_spots", "drying_blight"],
      spread: ["lower_to_upper", "rapid_whole_plant"],
      verify: "පත්‍ර මත දුඹුරු දාරයක් සහිත ඕවලාකාර දුඹුරු පැල්ලම් ඇත්දැයි බලන්න.",
      description: "පත්‍ර සහ කරල් ආවරණ මත දුඹුරු පැල්ලම් ඇති කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත කොටස් ඉවත් කර සුදුසු දිලීර නාශක උපදෙස් ලබාගන්න.",
      prevention: "රෝගී අපද්‍රව්‍ය පුළුස්සා බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "හෙල්මින්තොස්පෝරියම් පත්‍ර පුල්ලි (Helminthosporium Leaf Spot)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["localized_leaf", "lower_to_upper"],
      verify: "කුඩා රවුම් හෝ ඕවලාකාර දුඹුරු ලප පත්‍ර පුරා විසිරී ඇත්දැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ බඩඉරිඟු වගාවේ බහුලව දැකිය හැකි පත්‍ර පුල්ලි රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර වාතාශ්‍රය වැඩි කරන්න.",
      prevention: "නිරෝගී බීජ හා සමතුලිත පොහොර භාවිතා කරන්න."
    },
    {
      name: "දුඹුරු පුල්ලි රෝගය (Brown Spot)",
      parts: ["leaf", "stem"],
      symptoms: ["dark_spots", "rust_pustules"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පත්‍ර මැද නාරටිය දිගේ සහ කඳ මත කුඩා රවුම් දුඹුරු ලප තිබේදැයි බලන්න.",
      description: "පත්‍ර නාරටි සහ කඳ මත තද දුඹුරු පුල්ලි ඇති කරන දිලීර රෝගයකි.",
      treatment: "වගාවේ ජලය රැඳීම වළක්වා අධික ආසාදනයේදී කෘෂිකර්ම උපදෙස් පතන්න.",
      prevention: "පසේ ජල වහනය සකසා බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "යටි පුස් රෝගය (Downy Mildew)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["white_powder", "yellowing", "curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "උදෑසන කාලයේ පත්‍ර යටි පැත්තේ සුදු පැහැති පුස් තට්ටුවක් සහ කහ ඉරි ඇත්දැයි බලන්න.",
      description: "පැළ කුඩා වීම, කහ ඉරි ඇති වීම සහ පත්‍ර යටි පැත්තේ සුදු පුස් ඇති කරන රෝගයකි.",
      treatment: "ආසාදිත පැළ ගලවා විනාශ කරන්න. කෘෂිකර්ම උපදෙස් මත ප්‍රතිකාර යොදන්න.",
      prevention: "ප්‍රතිරෝධී බීජ භාවිතා කර ජලය බැස යාම හොඳින් සකසන්න."
    },
    {
      name: "කොපු අංගමාරය (Sheath Blight)",
      parts: ["leaf", "stem"],
      symptoms: ["dark_spots", "rot_ooze", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පොළොවට ආසන්න කඳ සහ පත්‍ර කොපු මත සර්ප හමක් වැනි පැල්ලම් ඇත්දැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ බඩඉරිඟු වගාවේ බහුලව හමුවන කොපු සහ කඳ ආසාදනය කරන දිලීර රෝගයකි.",
      treatment: "පහළ ආසාදිත පත්‍ර ඉවත් කර කෘෂිකර්ම උපදෙස් මත අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "පැළ ඝනත්වය අඩු කර හොඳ වාතාශ්‍රයක් පවත්වා ගන්න."
    },
    {
      name: "බැක්ටීරියා පත්‍ර අංගමාරය (Bacterial Leaf Blight)",
      parts: ["leaf"],
      symptoms: ["drying_blight", "yellowing", "rot_ooze"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "පත්‍ර දාරවලින් තෙත් පැහැති ඉරි ඇති වී පසුව වියළී යන්නේදැයි බලන්න.",
      description: "පත්‍ර මත දිගටි තෙත් පැල්ලම් ඇති කර පත්‍ර වියළී යන බැක්ටීරියා රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කරන්න. පත්‍ර තෙත්ව ඇති විට වගාව අතර ගමන් නොකරන්න.",
      prevention: "රෝග රහිත බීජ සහ පිරිසිදු උපකරණ භාවිතා කරන්න."
    },
    {
      name: "බැක්ටීරියා කඳ කුණු වීම (Bacterial Stalk Rot)",
      parts: ["stem", "whole_plant"],
      symptoms: ["rot_ooze", "wilting"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "කඳේ පහළ කොටස මෘදු වී දුගඳක් සහිතව කුණු වී ඇත්දැයි පරීක්ෂා කරන්න.",
      description: "කඳ මෘදු වී කුණු වීම නිසා මුළු ගසම කඩා වැටෙන බරපතල බැක්ටීරියා රෝගයකි.",
      treatment: "ආසාදිත ගස් වහාම ගලවා ඉවත් කරන්න. ක්ෂේත්‍රයේ ජලය රැඳීම නවත්වන්න.",
      prevention: "පසේ ජල වහනය දියුණු කර කෘමි හානි පාලනය කරන්න."
    },
    {
      name: "ෆියුසේරියම් කඳ කුණු වීම (Fusarium Stalk Rot)",
      parts: ["stem", "root"],
      symptoms: ["rot_ooze", "wilting", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "කඳ පලා බැලූ විට ඇතුළත රෝස හෝ සුදු පැහැති දිලීර වැඩීමක් ඇත්දැයි බලන්න.",
      description: "මුල් සහ කඳේ පහළ කොටස කුණු වී ගස අකාලයේ වියළී යන දිලීර රෝගයකි.",
      treatment: "රෝගී ගස් ඉවත් කර පසේ තෙතමනය හා පොහොර සමතුලිතව පවත්වා ගන්න.",
      prevention: "බෝග මාරුව සහ ශක්තිමත් ප්‍රභේද වගා කිරීම සිදු කරන්න."
    },
    {
      name: "අඟුරු කුණු වීම (Charcoal Rot)",
      parts: ["stem", "root"],
      symptoms: ["dark_spots", "wilting", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "කඳ ඇතුළත කුඩා කළු අඟුරු කුඩු වැනි තිත් ඇත්දැයි පරීක්ෂා කරන්න.",
      description: "වියළි කාලගුණයේදී කඳ හා මුල් කළු පැහැ ගැන්වී ගස වියළී යන රෝගයකි.",
      treatment: "නිසි ජල සම්පාදනය මගින් පැළවලට ආතතිය ඇති වීම වළක්වන්න.",
      prevention: "වියළි කාලවලදී නියමිත ජලය ලබා දී බෝග මාරුව කරන්න."
    },
    {
      name: "ඇන්ත්‍රැක්නෝස් කඳ කුණු වීම (Anthracnose Stalk Rot)",
      parts: ["stem", "leaf"],
      symptoms: ["dark_spots", "rot_ooze", "wilting"],
      spread: ["lower_to_upper", "rapid_whole_plant"],
      verify: "කඳේ පිටත දිලිසෙන කළු පැල්ලම් ඇති වී කඳ කැඩී යන්නේදැයි බලන්න.",
      description: "කඳ මත කළු පැල්ලම් ඇති කර කඳ දුර්වල කරන දිලීර රෝගයකි.",
      treatment: "රෝගී ගස් කපා ඉවත් කර වගාවෙන් පසු අපද්‍රව්‍ය විනාශ කරන්න.",
      prevention: "ප්‍රතිරෝධී ප්‍රභේද සහ බෝග මාරුව භාවිතා කරන්න."
    },
    {
      name: "සාමාන්‍ය අඟුරු රෝගය (Common Smut)",
      parts: ["fruit", "stem", "leaf"],
      symptoms: ["white_powder", "dark_spots", "curling_stunted"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "කරල් හෝ කඳ මත සුදු-රිදී පැහැති ගෙඩි (galls) ඇති වී පසුව කළු කුඩු පිටවේදැයි බලන්න.",
      description: "කරල් සහ කඳ මත ඉදිමුණු ගැට ඇති වී කළු බීජාණු කුඩු බවට පත්වන රෝගයකි.",
      treatment: "කළු කුඩු විසිරීමට පෙර ගැට කපා පුළුස්සා දමන්න.",
      prevention: "ශාකවලට යාන්ත්‍රික තුවාල සිදු වීම වළක්වා සමතුලිත පොහොර යොදන්න."
    },
    {
      name: "කරල් අඟුරු රෝගය (Head Smut)",
      parts: ["fruit", "whole_plant"],
      symptoms: ["dark_spots", "curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "මුළු කරල හෝ මල කළු පැහැති කුඩු ගොඩක් බවට පත්ව ඇත්දැයි බලන්න.",
      description: "කරල් හා මල් කළු කුඩු බවට පත් කරන පස හරහා බෝවන රෝගයකි.",
      treatment: "ආසාදිත ගස් සම්පූර්ණයෙන් ගලවා විනාශ කරන්න.",
      prevention: "බීජ ප්‍රතිකාර කර බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "ෆියුසේරියම් කරල් කුණු වීම (Fusarium Ear Rot)",
      parts: ["fruit"],
      symptoms: ["white_powder", "rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "බඩඉරිඟු ඇට මත සුදු හෝ රෝස පැහැති පුස් තට්ටුවක් ඇත්දැයි බලන්න.",
      description: "කරලේ ඇට මත සුදු/රෝස පුස් ඇති කර අස්වැන්න නරක් කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත කරල් වෙන් කර ඉවත් කරන්න (ආහාරයට ගැනීමෙන් වළකින්න).",
      prevention: "කරල් විදින පණුවන් පාලනය කර නියමිත වේලාවට අස්වැන්න නෙළන්න."
    },
    {
      name: "ඇස්පර්ජිලස් කරල් කුණු වීම (Aspergillus Ear Rot)",
      parts: ["fruit"],
      symptoms: ["white_powder", "rot_ooze", "yellowing"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "කරලේ ඇට මත කහ-කොළ පැහැති කුඩු වැනි පුස් ඇත්දැයි බලන්න.",
      description: "කහ-කොළ පුස් ඇති කර විෂ ද්‍රව්‍ය (Aflatoxin) නිපදවිය හැකි දිලීර රෝගයකි.",
      treatment: "ආසාදිත කරල් වහාම ඉවත් කර විනාශ කරන්න.",
      prevention: "නියමිත ජල සම්පාදනය සහ අස්වැන්න හොඳින් වියළා ගබඩා කිරීම සිදු කරන්න."
    },
    {
      name: "ගිබරෙල්ලා කරල් කුණු වීම (Gibberella Ear Rot)",
      parts: ["fruit"],
      symptoms: ["white_powder", "rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "කරලේ මුදුනේ සිට රතු-රෝස පැහැති පුස් පහළට පැතිරී ඇත්දැයි බලන්න.",
      description: "කරලේ අග සිට රෝස-රතු පුස් ඇති කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත කරල් වෙන් කර විනාශ කරන්න.",
      prevention: "බෝග මාරුව සහ අස්වැන්නෙන් පසු අපද්‍රව්‍ය ඉවත් කරන්න."
    },
    {
      name: "බඩඉරිඟු මොසැයික් වෛරස් රෝගය (Maize Mosaic Virus)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["yellowing", "curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර නාරටි දිගේ කහ-සුදු ඉරි සහ ගස කුඩා වීම දක්නට ලැබේදැයි බලන්න.",
      description: "කෘමීන් මගින් බෝවන වෛරස් රෝගයක් වන අතර පත්‍රවල කහ ඉරි සහ ගස මිටි වීම සිදු වේ.",
      treatment: "වෛරස් රෝග සුව කළ නොහැක. ආසාදිත ගස් ඉවත් කර කෘමීන් පාලනය කරන්න.",
      prevention: "කෘමි වාහකයන් (Planthoppers/Aphids) පාලනය කර වල් පැළෑටි ඉවත් කරන්න."
    }
  ],
  tomato: [
    {
      name: "බැක්ටීරියා පුල්ලි රෝගය (Bacterial Spot)",
      parts: ["leaf", "fruit", "stem"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "ගෙඩි මත ගොරෝසු කුඩා තිත් සහ පත්‍රවල කහ වළලු සහිත කළු ලප ඇත්දැයි බලන්න.",
      description: "තක්කාලි පත්‍ර, කඳ සහ ගෙඩි වල කළු-දුඹුරු පුල්ලි ඇති කරන බැක්ටීරියා රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර කෘෂිකර්ම උපදෙස් මත තඹ අඩංගු නාශකයක් යොදන්න.",
      prevention: "රෝග රහිත බීජ සහ පත්‍ර තෙත් නොවන ජල සම්පාදනය භාවිතා කරන්න."
    },
    {
      name: "මුල් අංගමාරය (Early Blight)",
      parts: ["leaf", "stem", "fruit"],
      symptoms: ["dark_spots", "yellowing", "drying_blight"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පහළ පත්‍රවල ඉලක්ක වළලු වැනි රවුම් දුඹුරු ලප ඇත්දැයි බලන්න.",
      description: "පැරණි පත්‍රවල වළලු ආකාර දුඹුරු ලප ඇති කරන දිලීර රෝගයකි.",
      treatment: "පහළ ආසාදිත පත්‍ර ඉවත් කර අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "බෝග මාරුව සහ පැළ අතර හොඳ වාතාශ්‍රයක් පවත්වා ගන්න."
    },
    {
      name: "පසු අංගමාරය (Late Blight)",
      parts: ["leaf", "stem", "fruit"],
      symptoms: ["dark_spots", "white_powder", "rot_ooze", "drying_blight"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර යටි පැත්තේ සුදු පුස් සහ කඳ/ගෙඩි ඉක්මනින් කළු වී කුණු වේදැයි බලන්න.",
      description: "තෙත් කාලගුණයේදී ඉතා ඉක්මනින් පැතිරී මුළු වගාවම විනාශ කළ හැකි රෝගයකි.",
      treatment: "රෝගී කොටස් වහා ඉවත් කර කෘෂිකර්ම උපදෙස් අනුව අනුමත ප්‍රතිකාර යොදන්න.",
      prevention: "වැසි කාලයේදී නිතර පරීක්ෂා කර උඩින් ජලය ඉසීමෙන් වළකින්න."
    },
    {
      name: "ඉලක්ක පුල්ලි රෝගය (Target Spot)",
      parts: ["leaf", "fruit", "stem"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පත්‍ර හා ගෙඩි මත වළලු සහිත දුඹුරු ලප ඇත්දැයි බලන්න.",
      description: "පත්‍ර කහ වී හැලී යාමට සලස්වන දිලීර රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර අවශ්‍ය නම් අනුමත දිලීර නාශක යොදන්න.",
      prevention: "පැළ අතර නිසි පරතරය සහ බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "පිටි පුස් රෝගය (Powdery Mildew)",
      parts: ["leaf", "stem"],
      symptoms: ["white_powder", "yellowing"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "පත්‍ර මතුපිට සුදු පිටි ඉසින ලද ආකාරයේ තට්ටුවක් ඇත්දැයි බලන්න.",
      description: "පත්‍ර මත සුදු පිටි වැනි පුස් ඇති කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර අවශ්‍ය නම් සල්ෆර් හෝ අනුමත දිලීර නාශක යොදන්න.",
      prevention: "හොඳ වාතාශ්‍රය සහ අධික නයිට්‍රජන් පාලනය කරන්න."
    },
    {
      name: "ඇන්ත්‍රැක්නෝස් ගෙඩි කුණු වීම (Anthracnose)",
      parts: ["fruit", "leaf"],
      symptoms: ["dark_spots", "rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "ඉදුණු ගෙඩි මත ගිලුණු රවුම් කළු ලප ඇත්දැයි පරීක්ෂා කරන්න.",
      description: "විශේෂයෙන් ඉදෙන තක්කාලි ගෙඩි මත ගිලුණු කුණු වීම් ඇති කරන රෝගයකි.",
      treatment: "ආසාදිත ගෙඩි ඉවත් කර පැළවලට ආධාරක (Staking) යොදා ගෙඩි පොළොවේ ගෑවීම වළක්වන්න.",
      prevention: "මුලට වසුන් (Mulch) යොදා බෝග මාරුව කරන්න."
    },
    {
      name: "සෙප්ටෝරියා පත්‍ර පුල්ලි (Septoria Leaf Spot)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "මැද අළු පැහැති කුඩා රවුම් ලප රාශියක් පහළ පත්‍රවල ඇත්දැයි බලන්න.",
      description: "පහළ පත්‍රවල කුඩා ලප රාශියක් ඇති කර පත්‍ර හැලීමට සලස්වන දිලීර රෝගයකි.",
      treatment: "පහළ රෝගී පත්‍ර ඉවත් කර සුදුසු දිලීර නාශක උපදෙස් ගන්න.",
      prevention: "වසුන් යෙදීම සහ බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "පත්‍ර පුස් රෝගය (Leaf Mold)",
      parts: ["leaf"],
      symptoms: ["yellowing", "white_powder"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පත්‍රය උඩ කහ පැල්ලම් සහ යටි පැත්තේ ඔලිව්-දුඹුරු වෙල්වට් පුස් ඇත්දැයි බලන්න.",
      description: "තෙතමනය වැඩි විට පත්‍ර යටි පැත්තේ පුස් ඇති කරන දිලීර රෝගයකි.",
      treatment: "වාතාශ්‍රය වැඩි කර ආසාදිත පත්‍ර ඉවත් කරන්න.",
      prevention: "ආර්ද්‍රතාවය පාලනය කර ප්‍රතිරෝධී ප්‍රභේද වගා කරන්න."
    },
    {
      name: "අළු පුස් රෝගය (Gray Mold)",
      parts: ["leaf", "fruit", "stem"],
      symptoms: ["white_powder", "rot_ooze"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "කඳ, මල් හෝ ගෙඩි මත අළු-දුඹුරු පැහැති පුස් ඇත්දැයි බලන්න.",
      description: "තුවාල වූ කඳ හා ගෙඩි මත අළු පැහැති පුස් ඇති කර කුණු කරන රෝගයකි.",
      treatment: "ආසාදිත කොටස් ප්‍රවේශමෙන් ඉවත් කර වාතාශ්‍රය වැඩි කරන්න.",
      prevention: "පැළ තුවාල වීම වළක්වා පරිසර තෙතමනය අඩු කරන්න."
    },
    {
      name: "පැළ මැරීමේ රෝගය (Damping-off)",
      parts: ["stem", "root", "whole_plant"],
      symptoms: ["wilting", "rot_ooze"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "තවානේ කුඩා පැළ පොළොව මට්ටමින් සිහින් වී කුණු වී වැටී ඇත්දැයි බලන්න.",
      description: "තවාන් අවධියේ කුඩා පැළ කඳ මුලින් කුණු වී මිය යන පසේ දිලීර රෝගයකි.",
      treatment: "අධික ජලය දැමීම නවත්වා රෝගී පැළ ඉවත් කරන්න. කෘෂිකර්ම උපදෙස් පතන්න.",
      prevention: "ජීවාණුහරණය කළ තවාන් මිශ්‍රණ සහ හොඳ ජල වහනය භාවිතා කරන්න."
    },
    {
      name: "කර මුල / මුල් කුණු වීම (Collar Rot / Root Rot)",
      parts: ["root", "stem", "whole_plant"],
      symptoms: ["rot_ooze", "wilting", "root_knots"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පොළොව මට්ටමේ කඳ කුණු වී හෝ මුල් කළු/දුඹුරු වී දුර්වල වී ඇත්දැයි බලන්න.",
      description: "කඳ පාදය සහ මුල් පද්ධතිය කුණු වීම නිසා පැළය මැලවී යන රෝගයකි.",
      treatment: "රෝගී පැළ ඉවත් කර ජලය රැඳීම නවත්වන්න. කෘෂිකර්ම උපදෙස් අනුව පස් ප්‍රතිකාර කරන්න.",
      prevention: "උස් පාත්තිවල වගා කර ජල වහනය සකසන්න."
    },
    {
      name: "ෆියුසේරියම් මැලවීම (Fusarium Wilt)",
      parts: ["whole_plant", "stem", "root"],
      symptoms: ["yellowing", "wilting"],
      spread: ["lower_to_upper", "rapid_whole_plant"],
      verify: "පහළ පත්‍ර හෝ ගසේ එක් පැත්තක් පමණක් කහ වී මැලවී, කඳ ඇතුළත දුඹුරු වී ඇත්දැයි බලන්න.",
      description: "පස හරහා පැතිරී ජල නාල අවහිර කර පැළය මැලවීමට සලස්වන දිලීර රෝගයකි.",
      treatment: "ආසාදිත ගස් ගලවා විනාශ කරන්න (පස වෙනත් තැන්වලට නොදමන්න).",
      prevention: "ප්‍රතිරෝධී ප්‍රභේද සහ දිගුකාලීන බෝග මාරුව භාවිතා කරන්න."
    },
    {
      name: "වර්ටිසිලියම් මැලවීම (Verticillium Wilt)",
      parts: ["whole_plant", "leaf", "stem"],
      symptoms: ["yellowing", "wilting", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පහළ පත්‍රවල V-හැඩයේ කහ පැල්ලම් ඇති වී දහවල් කාලයේ මැලවේදැයි බලන්න.",
      description: "පහළ පත්‍ර කහ වී වියළෙමින් ගස දුර්වල කරන පසේ දිලීර රෝගයකි.",
      treatment: "ආසාදිත ගස් ඉවත් කර වගාවෙන් පසු මුල් සමඟ පුළුස්සා දමන්න.",
      prevention: "බෝග මාරුව සහ ප්‍රතිරෝධී ප්‍රභේද වගා කරන්න."
    },
    {
      name: "බැක්ටීරියා මැලවීම (Bacterial Wilt)",
      parts: ["whole_plant", "stem", "root"],
      symptoms: ["wilting", "rot_ooze"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර කොළ පැහැයෙන් තිබියදීම ගස හදිසියේ මැලවේද? කඳ කැබැල්ලක් වතුර වීදුරුවක දැමූ විට කිරි පැහැති නූල් පිටවේදැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ තක්කාලි වගාවට දැඩි හානි කරන හදිසි මැලවීමේ බැක්ටීරියා රෝගයකි.",
      treatment: "මෙය සුව කළ නොහැක. ආසාදිත ගස් වහාම මුල් සමඟ ගලවා ඉවත් කරන්න.",
      prevention: "බැක්ටීරියා මැලවීමට ඔරොත්තු දෙන ප්‍රභේද සහ බද්ධ කළ පැළ භාවිතා කරන්න."
    },
    {
      name: "බැක්ටීරියා පිළිකා රෝගය (Bacterial Canker)",
      parts: ["stem", "leaf", "fruit", "whole_plant"],
      symptoms: ["wilting", "dark_spots", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "ගෙඩි මත සුදු වළලු සහිත කළු තිත් ('Bird's-eye spots') සහ කඳේ පැළීම් ඇත්දැයි බලන්න.",
      description: "පත්‍ර දාර පිළිස්සීම, ගෙඩි මත කුරුළු ඇස් වැනි ලප සහ ගස මැලවීම ඇති කරන රෝගයකි.",
      treatment: "ආසාදිත ගස් ඉවත් කර උපකරණ ජීවාණුහරණය කරන්න.",
      prevention: "සහතික කළ නිරෝගී බීජ භාවිතා කර බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "පත්‍ර කොඩවීමේ වෛරස් රෝගය (Yellow Leaf Curl Virus)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["curling_stunted", "yellowing"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "ඉහළ අලුත් පත්‍ර කුඩා වී, කහ පැහැ ගැන්වී හැන්දක් මෙන් උඩට හැකිළී ඇත්දැයි බලන්න.",
      description: "සුදු මැස්සන් මගින් බෝවන වෛරස් රෝගයකි. මල් හා ගෙඩි හටගැනීම අඩු වේ.",
      treatment: "දැඩි ආසාදිත පැළ ගලවා ඉවත් කර සුදු මැස්සන් පාලනය කරන්න.",
      prevention: "කෘමි දැල් භාවිතය, කහ ඇලෙන උගුල් සහ ප්‍රතිරෝධී ප්‍රභේද භාවිතා කරන්න."
    },
    {
      name: "තක්කාලි මොසැයික් වෛරස් රෝගය (Tomato Mosaic Virus)",
      parts: ["leaf", "fruit", "whole_plant"],
      symptoms: ["yellowing", "curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍රවල ලා හා තද කොළ පැල්ලම් සහ පත්‍ර පටු වීම ඇත්දැයි බලන්න.",
      description: "අත් හා උපකරණ මගින් පහසුවෙන් පැතිරෙන වෛරස් රෝගයකි.",
      treatment: "රෝගී ගස් ඉවත් කර අත් හා උපකරණ සබන් යොදා සෝදන්න.",
      prevention: "සහතික කළ බීජ භාවිතා කර වගාව තුළ දුම්කොළ භාවිතයෙන් වළකින්න."
    },
    {
      name: "පිපිඤ්ඤා මොසැයික් වෛරස් රෝගය (Cucumber Mosaic Virus)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["curling_stunted", "yellowing"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "අලුත් පත්‍ර සපත්තු ලේස් පටි මෙන් ඉතා සිහින් වී ('shoestring') ඇත්දැයි බලන්න.",
      description: "කුඩිත්තන් මගින් බෝවී පත්‍ර සිහින් වී ගස මිටි වන වෛරස් රෝගයකි.",
      treatment: "රෝගී පැළ ඉවත් කර කුඩිත්තන් පාලනය කරන්න.",
      prevention: "වල් පැළෑටි ඉවත් කර කෘමි පාලනය සිදු කරන්න."
    },
    {
      name: "මුදුන් කොඩවීමේ වෛරස් රෝගය (Tomato Curly Top Virus)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["curling_stunted", "yellowing"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර ඝන වී උඩට රෝල් වී යටි පැත්තේ නාරටි දම් පැහැ ගැන්වී ඇත්දැයි බලන්න.",
      description: "පත්‍ර හැකිළී දැඩි ලෙස කහ වී ගස වර්ධනය නතර වන වෛරස් රෝගයකි.",
      treatment: "ආසාදිත ගස් ඉවත් කර කෘමි වාහකයන් පාලනය කරන්න.",
      prevention: "තවාන් ආරක්ෂිත දැල් තුළ සාදා ගන්න."
    },
    {
      name: "පුල්ලි මැලවීමේ වෛරස් රෝගය (Tomato Spotted Wilt Virus)",
      parts: ["leaf", "fruit", "whole_plant"],
      symptoms: ["dark_spots", "curling_stunted", "wilting"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "තරුණ පත්‍රවල තඹ පැහැති ලප සහ ඉදුණු ගෙඩි මත කහ-රතු වළලු ඇත්දැයි බලන්න.",
      description: "පැළ මුදුන් කළු වී මැලවීම සහ ගෙඩි විකෘති වීම සිදු කරන වෛරස් රෝගයකි.",
      treatment: "රෝගී පැළ ගලවා ඉවත් කර තිප්ස් (Thrips) කෘමීන් පාලනය කරන්න.",
      prevention: "වල් පැළෑටි පාලනය සහ ප්‍රතිරෝධී ප්‍රභේද භාවිතා කරන්න."
    }
  ],
  brinjal: [
    {
      name: "බැක්ටීරියා අංගමාරය (Bacterial Blight)",
      parts: ["leaf", "stem"],
      symptoms: ["dark_spots", "drying_blight", "rot_ooze"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "පත්‍ර මත තෙත් පැහැති ලප ඇති වී පසුව කළු-දුඹුරු පැහැයට වියළී යන්නේදැයි බලන්න.",
      description: "වම්බටු පත්‍ර හා කඳ වියළී යාම සිදු කරන බැක්ටීරියා රෝගයකි.",
      treatment: "ආසාදිත කොටස් ඉවත් කර කෘෂිකර්ම උපදෙස් ලබාගන්න.",
      prevention: "නිරෝගී පැළ සහ බෝග මාරුව භාවිතා කරන්න."
    },
    {
      name: "බැක්ටීරියා පත්‍ර පුල්ලි (Bacterial Leaf Spot)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["localized_leaf", "lower_to_upper"],
      verify: "කහ දාරයක් සහිත කුඩා තද දුඹුරු ලප පත්‍ර මත ඇත්දැයි බලන්න.",
      description: "පත්‍ර මත කුඩා ලප ඇති වී පත්‍ර හැලී යන රෝගයකි.",
      treatment: "රෝගී පත්‍ර කඩා ඉවත් කර පිරිසිදු කරන්න.",
      prevention: "උඩින් ජලය ඉසීමෙන් වැළකී පිරිසිදු බීජ භාවිතා කරන්න."
    },
    {
      name: "බැක්ටීරියා මැලවීම (Bacterial Wilt)",
      parts: ["whole_plant", "stem", "root"],
      symptoms: ["wilting", "rot_ooze"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "කොළ පැහැති පත්‍ර තිබියදීම ගස මැලවේද? කඳ කපා වතුරේ දැමූ විට සුදු ද්‍රාවණයක් පිටවේදැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ වම්බටු වගාවට බහුලව හානි කරන හදිසි මැලවීමේ රෝගයකි.",
      treatment: "සුව කළ නොහැක. ආසාදිත ගස් මුල් සමඟ ගලවා ඉවත් කරන්න.",
      prevention: "ප්‍රතිරෝධී ප්‍රභේද (උදා: HORDI නිර්දේශිත වර්ග) සහ බෝග මාරුව භාවිතා කරන්න."
    },
    {
      name: "බැක්ටීරියා මෘදු කුණු වීම (Bacterial Soft Rot)",
      parts: ["fruit", "stem"],
      symptoms: ["rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "ගෙඩි හෝ කඳ මෘදු වී දියර ගලමින් දුගඳක් හමයිදැයි බලන්න.",
      description: "ගෙඩි හා කඳ මෘදු වී කුණු වන බැක්ටීරියා රෝගයකි.",
      treatment: "කුණු වූ ගෙඩි වහා ඉවත් කර ගෙඩි විදින පණුවන් පාලනය කරන්න.",
      prevention: "අස්වැන්න තුවාල නොවන සේ නෙළා ජල වහනය සකසන්න."
    },
    {
      name: "සර්කොස්පෝරා පත්‍ර පුල්ලි (Cercospora Leaf Spot)",
      parts: ["leaf"],
      symptoms: ["dark_spots", "yellowing"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "අළු මැදක් සහිත රවුම් දුඹුරු ලප පහළ පත්‍රවල ඇත්දැයි බලන්න.",
      description: "පත්‍ර කහ වී හැලීමට සලස්වන දිලීර පත්‍ර පුල්ලි රෝගයකි.",
      treatment: "රෝගී පත්‍ර ඉවත් කර අවශ්‍ය නම් අනුමත දිලීර නාශක යොදන්න.",
      prevention: "වාතාශ්‍රය වැඩි කර බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "මුල් අංගමාරය (Early Blight)",
      parts: ["leaf", "fruit"],
      symptoms: ["dark_spots", "yellowing", "drying_blight"],
      spread: ["lower_to_upper", "localized_leaf"],
      verify: "පත්‍ර මත වළලු ආකාර දුඹුරු ලප ඇත්දැයි බලන්න.",
      description: "පැරණි පත්‍රවල වළලු ලප ඇති කරන දිලීර රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර සුදුසු දිලීර නාශක උපදෙස් ලබාගන්න.",
      prevention: "පැළ අතර පරතරය සහ බෝග මාරුව පවත්වා ගන්න."
    },
    {
      name: "ඇන්ත්‍රැක්නෝස් රෝගය (Anthracnose)",
      parts: ["fruit", "leaf"],
      symptoms: ["dark_spots", "rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "ගෙඩි මත ගිලුණු කළු-දුඹුරු පැල්ලම් සහ රෝස පැහැ තිත් ඇත්දැයි බලන්න.",
      description: "වම්බටු ගෙඩි මත ගිලුණු කුණු වීම් ඇති කරන රෝගයකි.",
      treatment: "ආසාදිත ගෙඩි ඉවත් කර අවශ්‍ය නම් දිලීර නාශක උපදෙස් ගන්න.",
      prevention: "වගාව පිරිසිදුව තබා බෝග මාරුව කරන්න."
    },
    {
      name: "ෆොමොප්සිස් අංගමාරය (Phomopsis Blight)",
      parts: ["leaf", "stem", "fruit"],
      symptoms: ["dark_spots", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පත්‍රවල අළු පැල්ලම් මැද කුඩා කළු තිත් සහ කඳේ වියළි පැල්ලම් ඇත්දැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ වම්බටු වගාවේ බහුලව දැකිය හැකි පත්‍ර, කඳ හා ගෙඩි වලට හානි කරන රෝගයකි.",
      treatment: "ආසාදිත කොටස් ඉවත් කර කෘෂිකර්ම උපදෙස් අනුව අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "නිරෝගී බීජ භාවිතය සහ බෝග මාරුව සිදු කරන්න."
    },
    {
      name: "ෆොමොප්සිස් ගෙඩි කුණු වීම (Phomopsis Fruit Rot)",
      parts: ["fruit"],
      symptoms: ["dark_spots", "rot_ooze"],
      spread: ["localized_leaf", "scattered_field"],
      verify: "ගෙඩි මත මෘදු ලා දුඹුරු පැල්ලම් ඇති වී පසුව මුළු ගෙඩියම මමී වී කළු වේදැයි බලන්න.",
      description: "ගෙඩි මත පැල්ලම් ඇති වී ගෙඩි කුණු වී හැකිළෙන දිලීර රෝගයකි.",
      treatment: "රෝගී ගෙඩි කඩා විනාශ කරන්න.",
      prevention: "ගෙඩි පොළොවේ ගෑවීම වළක්වා පිරිසිදු බීජ සිටුවන්න."
    },
    {
      name: "පිටි පුස් රෝගය (Powdery Mildew)",
      parts: ["leaf"],
      symptoms: ["white_powder", "yellowing"],
      spread: ["localized_leaf", "rapid_whole_plant"],
      verify: "පත්‍ර මතුපිට සුදු පිටි වැනි කුඩු තට්ටුවක් ඇත්දැයි බලන්න.",
      description: "පත්‍ර මත සුදු පිටි තට්ටුවක් ඇති වී පත්‍ර වියළී යන රෝගයකි.",
      treatment: "ආසාදිත පත්‍ර ඉවත් කර අවශ්‍ය නම් අනුමත දිලීර නාශකයක් යොදන්න.",
      prevention: "හොඳ වාතාශ්‍රය තබා අධික නයිට්‍රජන් යෙදීමෙන් වළකින්න."
    },
    {
      name: "යටි පුස් රෝගය (Downy Mildew)",
      parts: ["leaf"],
      symptoms: ["white_powder", "yellowing"],
      spread: ["lower_to_upper", "rapid_whole_plant"],
      verify: "පත්‍රය උඩ කහ පැල්ලම් සහ යටි පැත්තේ අළු-දම් පුස් ඇත්දැයි බලන්න.",
      description: "තෙත් කාලගුණයේදී පත්‍ර යටි පැත්තේ පුස් ඇති කරන රෝගයකි.",
      treatment: "පහළ ආසාදිත පත්‍ර ඉවත් කර වාතාශ්‍රය වැඩි කරන්න.",
      prevention: "උදෑසන කාලයේ මුල්වලට පමණක් ජලය දමන්න."
    },
    {
      name: "ෆයිටොප්තොරා අංගමාරය (Phytophthora Blight)",
      parts: ["fruit", "stem", "leaf", "root"],
      symptoms: ["rot_ooze", "dark_spots", "wilting"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "තද වැසි පසු ගෙඩි හා කඳ මත සුදු පුස් සහිත තෙත් කුණු වීමක් ඇත්දැයි බලන්න.",
      description: "අධික තෙතමනයේදී ගෙඩි, කඳ සහ මුල් ඉක්මනින් කුණු කරන රෝගයකි.",
      treatment: "ආසාදිත පැළ හා ගෙඩි ඉවත් කර ක්ෂේත්‍රයේ ජලය බැස යාම සකසන්න.",
      prevention: "උස් පාත්ති සහ හොඳ ජල වහනය භාවිතා කරන්න."
    },
    {
      name: "ෆියුසේරියම් මැලවීම (Fusarium Wilt)",
      parts: ["whole_plant", "stem", "root"],
      symptoms: ["yellowing", "wilting"],
      spread: ["lower_to_upper", "rapid_whole_plant"],
      verify: "පහළ පත්‍ර කහ වී ගස මැලවී, කඳ ඇතුළත දුඹුරු පැහැ ගැන්වී ඇත්දැයි බලන්න.",
      description: "පස හරහා පැතිරී ගස කහ වී මැලවීමට සලස්වන දිලීර රෝගයකි.",
      treatment: "රෝගී ගස් ගලවා විනාශ කරන්න.",
      prevention: "බෝග මාරුව සහ ප්‍රතිරෝධී ප්‍රභේද භාවිතා කරන්න."
    },
    {
      name: "වර්ටිසිලියම් මැලවීම (Verticillium Wilt)",
      parts: ["whole_plant", "leaf", "stem"],
      symptoms: ["yellowing", "wilting", "drying_blight"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පහළ පත්‍ර දාර කහ වී දහවලේ ගස මැලවී රාත්‍රියේ නැවත ප්‍රකෘතිමත් වේදැයි බලන්න.",
      description: "ගසේ වර්ධනය අඩාල කර පත්‍ර කහ කරන පසේ දිලීර රෝගයකි.",
      treatment: "ආසාදිත ගස් ඉවත් කර භූමිය පිරිසිදු කරන්න.",
      prevention: "තක්කාලි/මිරිස් නොවන වෙනත් බෝග සමඟ මාරු කර වගා කරන්න."
    },
    {
      name: "පැළ මැරීමේ රෝගය (Damping-off)",
      parts: ["stem", "root", "whole_plant"],
      symptoms: ["wilting", "rot_ooze"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "තවාන් පැළ පොළොව මට්ටමින් කුණු වී කඩා වැටී ඇත්දැයි බලන්න.",
      description: "ශ්‍රී ලංකාවේ වම්බටු තවාන් වල බහුලව දැකිය හැකි පැළ මැරීමේ රෝගයකි.",
      treatment: "තවානට ජලය අඩු කර රෝගී පැළ ඉවත් කරන්න.",
      prevention: "තවාන් පස් ජීවාණුහරණය කර හොඳින් හිරු එළිය ලැබෙන සේ සකසන්න."
    },
    {
      name: "කර මුල කුණු වීම (Collar Rot)",
      parts: ["stem", "root"],
      symptoms: ["rot_ooze", "wilting"],
      spread: ["lower_to_upper", "scattered_field"],
      verify: "පොළොව මට්ටමේ කඳ කළු-දුඹුරු වී පොත්ත ගැලවී යන්නේදැයි බලන්න.",
      description: "කඳේ පාදය කුණු වීම නිසා පැළය මැලවී මිය යන රෝගයකි.",
      treatment: "පැළ මුල ජලය රැඳීම නවත්වා කෘෂිකර්ම උපදෙස් මත ප්‍රතිකාර යොදන්න.",
      prevention: "උස් පාත්ති සහ සුදුසු ජල වහනය පවත්වා ගන්න."
    },
    {
      name: "මුල් කුණු වීම (Root Rot)",
      parts: ["root", "whole_plant"],
      symptoms: ["rot_ooze", "wilting", "yellowing"],
      spread: ["scattered_field", "rapid_whole_plant"],
      verify: "ගස ගලවා බැලූ විට මුල් කළු පැහැ වී මෘදු වී කැඩී යන්නේදැයි බලන්න.",
      description: "අධික ජලය සහ පසේ දිලීර නිසා මුල් කුණු වී ගස මැරෙන රෝගයකි.",
      treatment: "ජලය දැමීම අඩු කර රෝගී ගස් ඉවත් කරන්න.",
      prevention: "පස බුරුල්ව හා ජලය හොඳින් බැස යන සේ තබාගන්න."
    },
    {
      name: "කුඩා පත්‍ර රෝගය (Little Leaf Disease)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍ර ඉතා කුඩා වී පටු වී ගස පඳුරක් මෙන් ඝනව වැඩී ඇත්දැයි බලන්න.",
      description: "පත්‍ර කීඩෑවන් මගින් බෝවන ශ්‍රී ලංකාවේ බහුල රෝගයකි. මල් හා ගෙඩි හට නොගනී.",
      treatment: "රෝගී ගස් වහාම ගලවා විනාශ කර පත්‍ර කීඩෑවන් පාලනය කරන්න.",
      prevention: "නිරෝගී පැළ සිටුවා වගාව අවට වල් පැළෑටි ඉවත් කරන්න."
    },
    {
      name: "මොසැයික් වෛරස් රෝගය (Mosaic Virus)",
      parts: ["leaf", "whole_plant"],
      symptoms: ["yellowing", "curling_stunted"],
      spread: ["rapid_whole_plant", "scattered_field"],
      verify: "පත්‍රවල කහ-කොළ පැල්ලම් සහ පත්‍ර විකෘති වීම දක්නට ලැබේදැයි බලන්න.",
      description: "පත්‍රවල පැහැය වෙනස් කර අස්වැන්න අඩු කරන වෛරස් රෝගයකි.",
      treatment: "රෝගී ගස් ඉවත් කර කුඩිත්තන් හා සුදු මැස්සන් පාලනය කරන්න.",
      prevention: "නිරෝගී පැළ භාවිතය සහ වල් පැළෑටි ඉවත් කිරීම සිදු කරන්න."
    },
    {
      name: "මුල් ගැට නෙමටෝඩා රෝගය (Root Knot Nematode)",
      parts: ["root", "whole_plant"],
      symptoms: ["root_knots", "yellowing", "wilting", "curling_stunted"],
      spread: ["scattered_field", "lower_to_upper"],
      verify: "දුර්වල ගසක් ප්‍රවේශමෙන් ගලවා මුල්වල කුඩා ගැටිති (Knots/Galls) ඇත්දැයි බලන්න.",
      description: "පසේ සිටින නෙමටෝඩා පණුවන් මුල්වල ගැට සෑදීම නිසා ගස මිටි වී දහවලේ මැලවෙන රෝගයකි.",
      treatment: "රෝගී ගස් මුල් සමඟ ඉවත් කර කාබනික පොහොර/දාස්පෙතියා (Marigold) වගාව වැනි ක්‍රම පිළිබඳ කෘෂිකර්ම උපදෙස් ගන්න.",
      prevention: "නිරෝගී තවාන් පැළ, බෝග මාරුව සහ කාබනික ද්‍රව්‍ය පසට එක් කරන්න."
    }
  ]
};

export function diagnoseBySymptoms({ crop, part, symptoms, spread }) {
  const list = SYMPTOM_DB[crop] || [];
  if (!list.length) return [];

  const scored = list.map(d => {
    let score = 0;
    let maxScore = 0;

    // Plant part match (weight 3)
    maxScore += 3;
    if (part && d.parts.includes(part)) {
      score += 3;
    }

    // Symptom overlap (weight 2 per selected symptom)
    if (symptoms.length > 0) {
      maxScore += symptoms.length * 2;
      for (const s of symptoms) {
        if (d.symptoms.includes(s)) score += 2;
      }
    }

    // Spread pattern match (weight 2)
    if (spread) {
      maxScore += 2;
      if (d.spread.includes(spread)) score += 2;
    }

    const matchPercent = maxScore > 0 ? Math.round((score / maxScore) * 100) : 0;
    return { ...d, score, matchPercent };
  });

  scored.sort((a, b) => b.score - a.score || b.matchPercent - a.matchPercent);
  return scored.slice(0, 3);
}
