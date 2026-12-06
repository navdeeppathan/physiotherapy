<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Specializations;
use Illuminate\Database\Seeder;

class PhysiotherapyExercisesSeeder extends Seeder
{
    public function run(): void
    {
        self::seedAll();
    }

    public static function seedAll(): array
    {
        $catalog = self::getCatalog();
        $conditionsAdded = 0;
        $exercisesAdded = 0;

        foreach ($catalog as $group) {
            $category = $group['category'];
            foreach ($group['conditions'] as $conditionName => $exercises) {
                $spec = Specializations::whereRaw('LOWER(name) = ?', [strtolower($conditionName)])->first();
                if (!$spec) {
                    $spec = Specializations::create([
                        'name'        => $conditionName,
                        'description' => $category . ' Rehabilitation',
                        'status'      => 1,
                    ]);
                    $conditionsAdded++;
                }

                foreach ($exercises as $exName) {
                    $exists = Exercise::where('specialization_id', $spec->id)
                        ->whereRaw('LOWER(name) = ?', [strtolower($exName)])
                        ->exists();

                    if (!$exists) {
                        Exercise::create([
                            'name'              => $exName,
                            'description'       => "{$exName} for {$conditionName}",
                            'category'          => $category,
                            'specialization_id' => $spec->id,
                            'sets_default'      => 3,
                            'reps_default'      => 10,
                            'status'            => 'active',
                        ]);
                        $exercisesAdded++;
                    }
                }
            }
        }

        return [
            'conditions_added' => $conditionsAdded,
            'exercises_added'  => $exercisesAdded,
        ];
    }

    public static function getCatalog(): array
    {
        return [
            [
                'category' => 'Neurological',
                'conditions' => [
                    'Stroke (CVA)' => [
                        'Passive ROM', 'Active-assisted ROM', 'Bridging', 'Sitting balance',
                        'Sit-to-stand', 'Weight shifting', 'Gait training',
                    ],
                    'Spinal Cord Injury' => [
                        'Passive ROM', 'Active ROM', 'Bed mobility', 'Trunk control exercises',
                        'Upper-limb strengthening', 'Transfer training', 'Supported standing',
                    ],
                    "Parkinson's Disease" => [
                        'BIG exercises', 'Marching', 'Trunk rotation', 'Balance training',
                        'Gait training', 'Sit-to-stand',
                    ],
                    'Cerebral Palsy' => [
                        'Stretching', 'Balance training', 'Crawling', 'Sitting practice',
                        'Standing practice', 'Gait training',
                    ],
                    'Multiple Sclerosis' => [
                        'ROM exercises', 'Strengthening', 'Coordination exercises', 'Balance training',
                        'Walking', 'Gentle aerobic exercises',
                    ],
                    'Facial Palsy' => [
                        'Eyebrow elevation', 'Gentle eye closure', 'Lip pursing',
                        'Cheek puffing', 'Smile practice',
                    ],
                ],
            ],
            [
                'category' => 'Orthopaedic',
                'conditions' => [
                    'Total Knee Replacement' => [
                        'Ankle pumps', 'Quadriceps setting', 'Heel slides', 'Straight leg raises',
                        'Knee extension', 'Walking', 'Sit-to-stand',
                    ],
                    'Total Hip Replacement' => [
                        'Ankle pumps', 'Gluteal setting', 'Heel slides', 'Supported hip abduction',
                        'Sit-to-stand', 'Walking',
                    ],
                    'ACL Reconstruction' => [
                        'Quadriceps setting', 'Heel slides', 'Straight leg raises', 'Mini squats',
                        'Balance training', 'Gait training',
                    ],
                    'Frozen Shoulder' => [
                        'Pendulum exercises', 'Wall climbing', 'Wand exercises', 'Shoulder flexion',
                        'Shoulder abduction', 'External rotation',
                    ],
                    'Rotator Cuff Injury' => [
                        'Pendulum exercises', 'Isometric shoulder exercises', 'External rotation',
                        'Internal rotation', 'Scapular strengthening',
                    ],
                    'Knee Osteoarthritis' => [
                        'Quadriceps setting', 'Straight leg raises', 'Heel slides', 'Calf raises',
                        'Stationary cycling', 'Walking',
                    ],
                    'Hip Osteoarthritis' => [
                        'Bridging', 'Hip abduction', 'Hip extension', 'Sit-to-stand', 'Walking',
                    ],
                    'Ankle Sprain' => [
                        'Ankle pumps', 'Ankle circles', 'Theraband exercises', 'Heel raises', 'Balance training',
                    ],
                    'Fracture Rehabilitation' => [
                        'ROM exercises', 'Isometric exercises', 'Progressive strengthening',
                        'Balance training', 'Gait training',
                    ],
                    'Tennis Elbow' => [
                        'Wrist extension', 'Wrist flexion', 'Grip strengthening', 'Forearm stretching',
                    ],
                    'Carpal Tunnel Syndrome' => [
                        'Tendon gliding', 'Median nerve gliding', 'Wrist ROM', 'Finger mobility',
                    ],
                    'Plantar Fasciitis' => [
                        'Calf stretching', 'Plantar fascia stretching', 'Toe curls', 'Towel scrunching',
                    ],
                ],
            ],
            [
                'category' => 'Spine',
                'conditions' => [
                    'Lower Back Pain' => [
                        'Pelvic tilts', 'Bridging', 'Cat-camel', 'Bird dog', 'Core strengthening', 'Walking',
                    ],
                    'Cervical Pain' => [
                        'Chin tucks', 'Neck isometrics', 'Shoulder rolls', 'Scapular retraction', 'Thoracic extension',
                    ],
                    'Lumbar Spondylosis' => [
                        'Pelvic tilts', 'Core strengthening', 'Walking', 'Gentle lumbar mobility',
                    ],
                    'Cervical Spondylosis' => [
                        'Chin tucks', 'Neck isometrics', 'Postural correction', 'Scapular strengthening',
                    ],
                    'Sciatica' => [
                        'Walking', 'Core stabilization', 'Gentle nerve gliding', 'Hip strengthening',
                    ],
                    'Scoliosis' => [
                        'Schroth exercises', 'Postural correction', 'Breathing exercises', 'Core strengthening',
                    ],
                    'Disc Prolapse' => [
                        'Direction-specific lumbar exercises', 'Core stabilization', 'Walking', 'Gentle mobility exercises',
                    ],
                    'Spinal Stenosis' => [
                        'Supported walking', 'Gentle trunk mobility', 'Core strengthening', 'Functional training',
                    ],
                ],
            ],
            [
                'category' => 'Cardiac',
                'conditions' => [
                    'Myocardial Infarction' => [
                        'Supervised walking', 'Gentle ROM', 'Breathing exercises', 'Progressive aerobic training',
                    ],
                    'Coronary Artery Disease' => [
                        'Walking', 'Stationary cycling', 'Light resistance exercises', 'Warm-up and cool-down',
                    ],
                    'Heart Failure' => [
                        'Monitored walking', 'Gentle ROM', 'Breathing exercises', 'Functional training',
                    ],
                    'Post-CABG' => [
                        'Ankle pumps', 'Walking', 'Shoulder ROM', 'Breathing exercises', 'Thoracic mobility',
                    ],
                ],
            ],
            [
                'category' => 'Pulmonary',
                'conditions' => [
                    'COPD' => [
                        'Pursed-lip breathing', 'Diaphragmatic breathing', 'Walking', 'Thoracic expansion',
                    ],
                    'Asthma' => [
                        'Breathing control', 'Diaphragmatic breathing', 'Relaxation exercises', 'Walking',
                    ],
                    'Bronchiectasis' => [
                        'Active cycle of breathing technique', 'Huffing', 'Thoracic expansion', 'Walking',
                    ],
                    'Pneumonia Recovery' => [
                        'Deep breathing', 'Supported coughing', 'Thoracic expansion', 'Walking',
                    ],
                    'Post-COVID Rehabilitation' => [
                        'Breathing exercises', 'Walking', 'ROM', 'Gradual strengthening',
                    ],
                ],
            ],
            [
                'category' => 'Speech & Swallow',
                'conditions' => [
                    'Aphasia' => [
                        'Picture naming', 'Word repetition', 'Sentence formation', 'Reading aloud', 'Functional conversation',
                    ],
                    'Dysarthria' => [
                        'Articulation practice', 'Word repetition', 'Speech clarity exercises', 'Functional communication',
                    ],
                    'Dysphagia' => [
                        'Effortful swallow', 'Tongue exercises', 'Lip exercises', 'CTAR when indicated', 'Individualised swallowing strategies',
                    ],
                    'Apraxia of Speech' => [
                        'Sound repetition', 'Word practice', 'Syllable sequencing', 'Functional speech practice',
                    ],
                ],
            ],
            [
                'category' => 'Vestibular',
                'conditions' => [
                    'Vertigo' => [
                        'Gaze stabilization', 'VOR exercises', 'Balance training', 'Habituation exercises',
                    ],
                    'BPPV' => [
                        'Epley manoeuvre', 'Brandt-Daroff exercises', 'Canalith repositioning',
                    ],
                    'Vestibular Hypofunction' => [
                        'VOR x1', 'VOR x2', 'Walking with head turns', 'Balance training',
                    ],
                ],
            ],
            [
                'category' => 'Pain',
                'conditions' => [
                    'Chronic Pain' => [
                        'Gentle ROM', 'Walking', 'Stretching', 'Progressive strengthening',
                    ],
                    'Fibromyalgia' => [
                        'Gentle aerobic exercises', 'Stretching', 'Relaxation', 'Walking',
                    ],
                    'Myofascial Pain' => [
                        'Gentle stretching', 'Mobility exercises', 'Postural correction', 'Relaxation',
                    ],
                    'Osteoarthritis' => [
                        'ROM', 'Isometric strengthening', 'Walking', 'Functional exercises',
                    ],
                ],
            ],
            [
                'category' => 'Geriatric & Special',
                'conditions' => [
                    'Geriatric Rehabilitation' => [
                        'Sit-to-stand', 'Heel raises', 'Balance training', 'Walking',
                    ],
                    'Fall Prevention' => [
                        'Tandem stance', 'Weight shifting', 'Stepping exercises', 'Gait training',
                    ],
                    'Amputee Rehabilitation' => [
                        'ROM', 'Strengthening', 'Transfer training', 'Prosthetic gait training',
                    ],
                    'Sports Injury' => [
                        'Strengthening', 'Balance exercises', 'Agility training', 'Plyometric training',
                    ],
                    'Paediatric Rehabilitation' => [
                        'Tummy time', 'Rolling', 'Crawling', 'Sitting', 'Standing', 'Walking',
                    ],
                    'Pelvic Floor Dysfunction' => [
                        'Kegel exercises', 'Diaphragmatic breathing', 'Pelvic tilts', 'Core exercises',
                    ],
                    'Lymphedema' => [
                        'Ankle pumps', 'ROM', 'Walking', 'Muscle-pump exercises',
                    ],
                    "Bell's Palsy" => [
                        'Gentle facial movements', 'Lip closure', 'Smile practice', 'Facial coordination',
                    ],
                    'Balance Disorders' => [
                        'Weight shifting', 'Tandem stance', 'Supported single-leg standing', 'Stepping practice', 'Gait training',
                    ],
                ],
            ],
        ];
    }
}
