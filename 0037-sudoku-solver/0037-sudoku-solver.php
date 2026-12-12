class Solution {
    /**
     * @param String[][] $board
     * @return NULL
     */
    function solveSudoku(&$board) {
        $rows = array_fill(0, 9, array_fill(1, 9, false));
        $cols = array_fill(0, 9, array_fill(1, 9, false));
        $boxes = array_fill(0, 9, array_fill(1, 9, false));
        $empty = [];

        for ($r = 0; $r < 9; $r++) {
            for ($c = 0; $c < 9; $c++) {
                $ch = $board[$r][$c];
                if ($ch === '.') {
                    $empty[] = [$r, $c];
                } else {
                    $d = (int)$ch;
                    $b = intdiv($r, 3) * 3 + intdiv($c, 3);
                    $rows[$r][$d] = true;
                    $cols[$c][$d] = true;
                    $boxes[$b][$d] = true;
                }
            }
        }

        $this->backtrack($board, $empty, 0, $rows, $cols, $boxes);
    }

    private function backtrack(&$board, &$empty, $idx, &$rows, &$cols, &$boxes) {
        if ($idx === count($empty)) {
            return true;
        }

        [$r, $c] = $empty[$idx];
        $b = intdiv($r, 3) * 3 + intdiv($c, 3);

        for ($d = 1; $d <= 9; $d++) {
            if ($rows[$r][$d] || $cols[$c][$d] || $boxes[$b][$d]) {
                continue;
            }

            $board[$r][$c] = (string)$d;
            $rows[$r][$d] = true;
            $cols[$c][$d] = true;
            $boxes[$b][$d] = true;

            if ($this->backtrack($board, $empty, $idx + 1, $rows, $cols, $boxes)) {
                return true;
            }

            $board[$r][$c] = '.';
            $rows[$r][$d] = false;
            $cols[$c][$d] = false;
            $boxes[$b][$d] = false;
        }

        return false;
    }
}